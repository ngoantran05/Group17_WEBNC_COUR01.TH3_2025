<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(), // Tiêu đề ngẫu nhiên
            'content' => $this->faker->paragraph(5), // Nội dung 5 đoạn
        ];
    }
}
