<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Category;
use App\Models\Lyric;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        // Categories
        $rock = Category::create(['name' => 'Rock']);
        $pop = Category::create(['name' => 'Pop']);
        $jazz = Category::create(['name' => 'Jazz']);

        // Artists
        $queen = Artist::create(['name' => 'Queen']);
        $beatles = Artist::create(['name' => 'The Beatles']);
        $adele = Artist::create(['name' => 'Adele']);

        // Albums
        $opera = Album::create(['title' => 'A Night at the Opera', 'artist_id' => $queen->id]);
        $abbey = Album::create(['title' => 'Abbey Road', 'artist_id' => $beatles->id]);
        $twentyOne = Album::create(['title' => '21', 'artist_id' => $adele->id]);

        Lyric::create([
            'title' => 'Bohemian Rhapsody',
            'slug' => 'bohemian-rhapsody',
            'content' => "Is this the real life?\nIs this just fantasy?\nCaught in a landslide,\nNo escape from reality.",
            'artist_id' => $queen->id,
            'album_id' => $opera->id,
            'category_id' => $rock->id,
            'youtube_url' => 'https://youtube.com/watch?v=fJ9rUzIMcZQ',
            'is_published' => true,
            'views' => 1250,
        ]);

        Lyric::create([
            'title' => 'Hey Jude',
            'slug' => 'hey-jude',
            'content' => "Hey Jude, don't make it bad.\nTake a sad song and make it better.",
            'artist_id' => $beatles->id,
            'album_id' => $abbey->id,
            'category_id' => $rock->id,
            'youtube_url' => 'https://youtube.com/watch?v=gmV8ljH3bZU',
            'is_published' => true,
            'views' => 980,
        ]);

        Lyric::create([
            'title' => 'Someone Like You',
            'slug' => 'someone-like-you',
            'content' => "I heard that you're settled down.\nThat you found a girl and you're married now.",
            'artist_id' => $adele->id,
            'album_id' => $twentyOne->id,
            'category_id' => $pop->id,
            'youtube_url' => 'https://youtube.com/watch?v=hLQl3WQQoQ0',
            'is_published' => true,
            'views' => 2100,
        ]);
    }
}
