<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Song>
 */
class SongFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $songTitles = [
            'Love Story', 'Shape of You', 'Blinding Lights', 'Someone Like You',
            'Perfect', 'Beautiful', 'Memories', 'Photograph', 'Thinking Out Loud',
            'Stay', 'Levitating', 'Circles', 'Watermelon Sugar', 'Sunflower',
            'Believer', 'Radioactive', 'Thunder', 'Bad Guy', 'Happier',
        ];

        return [
            'title' => fake()->boolean(60) 
                ? fake()->randomElement($songTitles) . ' ' . fake()->numberBetween(1, 100)
                : fake()->words(fake()->numberBetween(1, 4), true),
            'duration' => fake()->numberBetween(120, 300), // 2-5 minutes
        ];
    }
}
