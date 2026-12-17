<?php

namespace Tests\Feature;

use App\Models\Lyric;
use Illuminate\Pagination\LengthAwarePaginator;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_root_route_redirects_to_the_lyrics_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('lyrics.index'));
    }

    public function test_dashboard_login_page_renders_without_dashboard_navigation(): void
    {
        $this->get('/dashboard/login')
            ->assertOk()
            ->assertSee('Sign in')
            ->assertDontSee('My Lyrics v1.0');
    }

    public function test_dashboard_login_shows_email_validation_errors(): void
    {
        $this->followingRedirects()
            ->from('/dashboard/login')
            ->post('/dashboard/login', [
                'email' => 'not-an-email',
                'password' => 'password',
            ])
            ->assertOk()
            ->assertSeeText('The email field must be a valid email address.')
            ->assertSee('role="alert"', false);
    }

    public function test_the_lyrics_index_renders_a_published_badge(): void
    {
        $lyric = new Lyric(['title' => 'Published lyric', 'is_published' => true, 'views' => 0]);
        $lyric->setAttribute('id', 1);
        $lyric->setRelation('artist', null);
        $lyric->setRelation('album', null);
        $lyric->setRelation('category', null);

        $lyrics = new LengthAwarePaginator(
            collect([$lyric]),
            1,
            10,
        );

        $this->view('lyrics.index', ['lyrics' => $lyrics, 'search' => ''])
            ->assertSee('<span class="app-badge app-badge-success">Yes</span>', false);
    }
}
