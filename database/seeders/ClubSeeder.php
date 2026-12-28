<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            ['name' => 'Real Madrid', 'type' => 'club', 'country' => 'Spanyol', 'league' => 'La Liga'],
            ['name' => 'Manchester United', 'type' => 'club', 'country' => 'Inggris', 'league' => 'Premier League'],
            ['name' => 'FC Barcelona', 'type' => 'club', 'country' => 'Spanyol', 'league' => 'La Liga'],
            ['name' => 'Liverpool', 'type' => 'club', 'country' => 'Inggris', 'league' => 'Premier League'],
            ['name' => 'Arsenal', 'type' => 'club', 'country' => 'Inggris', 'league' => 'Premier League'],
            ['name' => 'AC Milan', 'type' => 'club', 'country' => 'Italia', 'league' => 'Serie A'],
            ['name' => 'Bayern Munich', 'type' => 'club', 'country' => 'Jerman', 'league' => 'Bundesliga'],
            ['name' => 'Manchester City', 'type' => 'club', 'country' => 'Inggris', 'league' => 'Premier League'],
            ['name' => 'Argentina', 'type' => 'national_team', 'country' => 'Argentina', 'league' => 'CONMEBOL'],
            ['name' => 'Brazil', 'type' => 'national_team', 'country' => 'Brasil', 'league' => 'CONMEBOL'],
            ['name' => 'Portugal', 'type' => 'national_team', 'country' => 'Portugal', 'league' => 'UEFA'],
            ['name' => 'France', 'type' => 'national_team', 'country' => 'Prancis', 'league' => 'UEFA'],
            ['name' => 'Germany', 'type' => 'national_team', 'country' => 'Jerman', 'league' => 'UEFA'],
            ['name' => 'Indonesia', 'type' => 'national_team', 'country' => 'Indonesia', 'league' => 'AFC'],
        ];

        foreach ($clubs as $club) {
            Club::updateOrCreate(
                ['slug' => Str::slug($club['name'])],
                [
                    'name' => $club['name'],
                    'type' => $club['type'],
                    'country' => $club['country'],
                    'league' => $club['league'],
                    'is_active' => true,
                ]
            );
        }
    }
}
