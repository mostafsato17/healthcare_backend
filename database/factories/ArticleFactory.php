<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'         => $this->faker->sentence(4),
            'text'          => $this->faker->paragraph(3),
            'article_photo' => 'uploads/default_article.jpg',
        ];
    }
}
