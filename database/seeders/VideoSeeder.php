<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Video::create([
                'title' => "Video {$i}",
                'url' => "https://example.com/video-{$i}",
                'thumbnail' => "video{$i}.jpg",
            ]);
        }
    }
}
