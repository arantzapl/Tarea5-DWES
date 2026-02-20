<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;


class PostFactory extends Factory {

    protected $model = Post::class;


    public function definition(){

        return [
            'titulo' => $this->faker->sentence(),
            'contenido' => $this->faker->paragraph(3, true),
        ];
    }
}
