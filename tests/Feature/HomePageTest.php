<?php

namespace Tests\Feature;

use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProfileSeeder::class);
    }

    public function test_home_page_renders_with_seeded_profile(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('profile.name', 'Paul Nderitu')
                ->where('profile.email', 'Paul@nderitu.africa')
                ->where('profile.location', 'Nairobi, Kenya')
                ->has('experiences', 3)
                ->has('skill_groups', 6)
                ->has('education', 8)
                ->has('projects', 3),
            );
    }

    public function test_home_page_exposes_avatar_and_og_image_paths(): void
    {
        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->where('profile.avatar_path', '/images/paul-photo.png')
                ->where('profile.og_image_path', '/images/paul-photo.png'),
            );
    }

    public function test_robots_and_sitemap_are_served(): void
    {
        $robots = $this->get('/robots.txt')->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $robots->headers->get('content-type'));
        $robots->assertSee('Sitemap:');

        $sitemap = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringStartsWith('application/xml', (string) $sitemap->headers->get('content-type'));
        $sitemap->assertSee('<urlset', false);
    }

    public function test_page_view_is_recorded_for_home(): void
    {
        $this->assertDatabaseCount('page_views', 0);

        $this->get('/')->assertOk();

        $this->assertDatabaseHas('page_views', ['path' => '/']);
    }
}
