<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Article::create([
                'title' => "Article {$i}",
                'slug' => Str::slug("Article {$i}"),
                'content' => "This is the content of article {$i}. This is dummy content for membership testing.",
                'thumbnail' => "article{$i}.jpg",
            ]);
        }
    }
}
