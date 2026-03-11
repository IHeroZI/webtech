<?php

namespace Database\Seeders;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $artists = Artist::all();
        
        foreach ($artists as $artist) {
            $count = fake()->numberBetween(3, 15);
            Song::factory()->count($count)->create([
                'artist_id' => $artist->id,
            ]);
        }
    }
}