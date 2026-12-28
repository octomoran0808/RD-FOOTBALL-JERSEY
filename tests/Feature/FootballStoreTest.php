<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Club;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FootballStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $this->get('/home')->assertRedirect('/login');
        $this->get('/catalog')->assertRedirect('/login');
        $this->get('/cart')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_public_registration_creates_user_role_and_redirects_to_home(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'phone' => '081299998888',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect('/home');
        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_role_based_access_control_isolates_admin_and_user_routes(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::where('email', 'budi@example.com')->firstOrFail();

        $this->actingAs($user)->get('/home')->assertOk();
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/home')->assertForbidden();
    }

    public function test_admin_can_browse_all_management_pages_and_crud_product(): void
    {
        Storage::fake('public');
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/clubs')->assertOk();
        $this->actingAs($admin)->get('/admin/stocks')->assertOk();
        $this->actingAs($admin)->get('/admin/customers')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/payments')->assertOk();
        $this->actingAs($admin)->get('/admin/shipping')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        $category = Category::firstOrFail();
        $club = Club::firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'club_id' => $club->id,
            'name' => 'Jersey Test Edition 2026',
            'sku' => 'FJS-TEST-2026',
            'season' => '2025/2026',
            'jersey_type' => 'home',
            'version' => 'player_version',
            'allow_custom_name' => '1',
            'description' => 'Deskripsi produk uji lengkap.',
            'price' => 1200000,
            'discount_price' => 999000,
            'status' => 'active',
            'is_featured' => '1',
            'stocks' => ['S' => 5, 'M' => 10, 'L' => 10, 'XL' => 5, 'XXL' => 2],
        ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['sku' => 'FJS-TEST-2026']);
    }

    public function test_full_end_to_end_shopping_checkout_payment_verification_and_shipping_flow(): void
    {
        Storage::fake('local');

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $otherUser = User::where('email', 'siti@example.com')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $product = Product::where('sku', 'FJS-RM-2526-H')->firstOrFail();
        $sizeM = ProductSize::where('product_id', $product->id)->where('size', 'M')->firstOrFail();
        $initialStock = $sizeM->stock;

        // 1. User adds jersey to cart
        $this->actingAs($user)->post('/cart', [
            'product_id' => $product->id,
            'product_size_id' => $sizeM->id,
            'quantity' => 2,
            'custom_name' => 'VINICIUS',
            'custom_number' => '7',
        ])->assertRedirect('/cart');

        // 2. User checks out
        $address = $user->addresses()->firstOrFail();
        $checkoutResponse = $this->actingAs($user)->post('/checkout', [
            'address_id' => $address->id,
            'shipping_method' => 'JNE REG',
            'payment_method' => 'bca',
            'notes' => 'Tolong kirim cepat',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutResponse->assertRedirect(route('orders.payment', $order));

        // Verify authoritative snapshot pricing and stock reservation
        $expectedSubtotal = $product->effective_price * 2;
        $this->assertEquals($expectedSubtotal, (float) $order->subtotal);
        $this->assertEquals($expectedSubtotal + 18000, (float) $order->total_amount);
        $this->assertSame($initialStock - 2, $sizeM->fresh()->stock);

        // 3. Another user cannot access this order or its payment
        $this->actingAs($otherUser)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($otherUser)->get(route('orders.payment', $order))->assertForbidden();

        // 4. User uploads payment proof (does NOT mark payment berhasil yet)
        $proofFile = UploadedFile::fake()->create('bukti-transfer.jpg', 200, 'image/jpeg');
        $this->actingAs($user)->post(route('orders.payment.upload', $order), [
            'payment_method' => 'bca',
            'sender_name' => 'Budi Santoso',
            'sender_account' => '8800112233',
            'proof_image' => $proofFile,
        ])->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame('menunggu_verifikasi', $order->status);
        $this->assertSame('menunggu_verifikasi', $order->payment->status);
        Storage::disk('local')->assertExists($order->payment->proof_image);

        // Private proof protection for other user
        $this->actingAs($otherUser)->get(route('orders.payment.proof', $order))->assertForbidden();
        $this->actingAs($user)->get(route('orders.payment.proof', $order))->assertOk();

        // 5. Admin verifies payment as approved
        $this->actingAs($admin)->post(route('admin.payments.verify', $order->payment), [
            'decision' => 'approve',
        ])->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('berhasil', $order->payment->status);
        $this->assertSame('diproses', $order->status);

        // 6. Admin ships order with tracking number
        $this->actingAs($admin)->patch(route('admin.shipping.update', $order->shipping), [
            'courier' => 'JNE',
            'service_type' => 'REG',
            'tracking_number' => 'JNE1234567890',
            'status' => 'dikirim',
        ])->assertSessionHas('success');

        $this->assertSame('dikirim', $order->fresh()->status);
        $this->assertSame('JNE1234567890', $order->shipping->fresh()->tracking_number);

        // 7. User confirms order received
        $this->actingAs($user)->patch(route('orders.confirm-received', $order))
            ->assertSessionHas('success');

        $this->assertSame('selesai', $order->fresh()->status);
        $this->assertSame('selesai', $order->shipping->fresh()->status);

        // 8. Admin exports report CSV
        $this->actingAs($admin)->get('/admin/reports/export?period=monthly')->assertOk();
    }

    public function test_cancelling_unpaid_order_restores_stock(): void
    {
        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $product = Product::where('sku', 'FJS-MU-2526-H')->firstOrFail();
        $sizeL = ProductSize::where('product_id', $product->id)->where('size', 'L')->firstOrFail();
        $initialStock = $sizeL->stock;

        $this->actingAs($user)->post('/cart', [
            'product_id' => $product->id,
            'product_size_id' => $sizeL->id,
            'quantity' => 3,
        ]);

        $address = $user->addresses()->firstOrFail();
        $this->actingAs($user)->post('/checkout', [
            'address_id' => $address->id,
            'shipping_method' => 'SiCepat REG',
            'payment_method' => 'bri',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $this->assertSame($initialStock - 3, $sizeL->fresh()->stock);

        $this->actingAs($user)->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');

        $this->assertSame('dibatalkan', $order->fresh()->status);
        $this->assertFalse($order->fresh()->stock_deducted);
        $this->assertSame($initialStock, $sizeL->fresh()->stock);
    }

    public function test_user_cannot_buy_out_of_stock_size(): void
    {
        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $barca = Product::where('sku', 'FJS-FCB-2526-H')->firstOrFail();
        $sizeXXL = ProductSize::where('product_id', $barca->id)->where('size', 'XXL')->firstOrFail();
        $this->assertSame(0, $sizeXXL->stock);

        $this->actingAs($user)->post('/cart', [
            'product_id' => $barca->id,
            'product_size_id' => $sizeXXL->id,
            'quantity' => 1,
        ])->assertSessionHas('error');
    }

    public function test_user_can_filter_catalog_manage_cart_and_profile(): void
    {
        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $product = Product::where('sku', 'FJS-RM-2526-H')->firstOrFail();
        $sizeL = ProductSize::where('product_id', $product->id)->where('size', 'L')->firstOrFail();

        $this->actingAs($user)->get('/catalog?search=Real+Madrid&category=home-jersey&sort=price_asc&in_stock=1')
            ->assertOk()
            ->assertSee($product->name);

        $this->actingAs($user)->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee($product->name);

        $this->actingAs($user)->post('/cart', [
            'product_id' => $product->id,
            'product_size_id' => $sizeL->id,
            'quantity' => 1,
        ]);

        $cartItem = $user->cart()->firstOrFail()->items()->firstOrFail();
        $this->actingAs($user)->patch(route('cart.update', $cartItem), ['quantity' => 2])
            ->assertSessionHas('success');
        $this->assertSame(2, $cartItem->fresh()->quantity);

        $this->actingAs($user)->delete(route('cart.destroy', $cartItem))
            ->assertSessionHas('success');

        $this->actingAs($user)->get('/profile')->assertOk();
        $this->actingAs($user)->post('/profile/addresses', [
            'label' => 'Apartemen',
            'recipient_name' => 'Budi Santoso',
            'recipient_phone' => '081234567890',
            'address_line' => 'Jl. Rasuna Said No. 10',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12940',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'label' => 'Apartemen',
        ]);
    }

    public function test_admin_rejecting_payment_and_archiving_ordered_product(): void
    {
        Storage::fake('local');
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::where('email', 'andi@example.com')->firstOrFail();
        $order = Order::where('user_id', $user->id)->where('status', 'menunggu_verifikasi')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.payments.verify', $order->payment), [
            'decision' => 'reject',
            'rejection_reason' => 'Foto bukti transfer buram.',
        ])->assertSessionHas('success');

        $this->assertSame('ditolak', $order->payment->fresh()->status);
        $this->assertSame('menunggu_pembayaran', $order->fresh()->status);

        $orderedProduct = Product::where('sku', 'FJS-RM-2526-H')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.products.destroy', $orderedProduct))
            ->assertRedirect('/admin/products');
        $this->assertSame('archived', $orderedProduct->fresh()->status);
    }

    public function test_admin_can_crud_users_and_is_protected_from_self_deletion(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::where('email', 'budi@example.com')->firstOrFail();

        // Non-admin blocked
        $this->actingAs($user)->get('/admin/users')->assertForbidden();

        // Index & create page
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();

        // Create new user (admin or user)
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staff Admin Baru',
            'email' => 'staff@footballstore.id',
            'phone' => '081277776666',
            'role' => 'admin',
            'is_active' => '1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/admin/users');

        $created = User::where('email', 'staff@footballstore.id')->firstOrFail();
        $this->assertSame('admin', $created->role);

        // Show & edit page
        $this->actingAs($admin)->get(route('admin.users.show', $created))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.edit', $created))->assertOk();

        // Update user without changing password
        $this->actingAs($admin)->put(route('admin.users.update', $created), [
            'name' => 'Staff Updated',
            'email' => 'staff@footballstore.id',
            'phone' => '081200009999',
            'role' => 'user',
            'is_active' => '1',
        ])->assertRedirect('/admin/users');

        $created->refresh();
        $this->assertSame('Staff Updated', $created->name);
        $this->assertSame('user', $created->role);

        // Cannot delete self
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertRedirect('/admin/users')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Delete unused user
        $this->actingAs($admin)->delete(route('admin.users.destroy', $created))
            ->assertRedirect('/admin/users')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);

        // User with existing orders is deactivated instead of deleted
        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect('/admin/users')
            ->assertSessionHas('success');
        $this->assertFalse($user->fresh()->is_active);
    }
}
