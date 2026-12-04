<?php

namespace Tests\Feature;

use App\Models\CompetitionTeam;
use App\Models\Division;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_public_page_renders(): void
    {
        $pages = ['/', '/profil', '/divisi', '/tim-krti', '/prestasi', '/struktur'];
        $pages = array_merge(
            $pages,
            Division::pluck('slug')->map(fn ($s) => "/divisi/$s")->all(),
            CompetitionTeam::pluck('slug')->map(fn ($s) => "/tim-krti/$s")->all(),
        );

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_unknown_slugs_return_404(): void
    {
        $this->get('/divisi/tidak-ada')->assertNotFound();
        $this->get('/tim-krti/tidak-ada')->assertNotFound()->assertSee('Sinyal hilang di udara.');
    }

    public function test_pages_have_seo_meta(): void
    {
        $this->get('/profil')
            ->assertSee('<meta name="description"', false)
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('<link rel="canonical"', false);
    }

    public function test_sitemap_lists_every_detail_page(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        foreach (Division::pluck('slug') as $slug) {
            $response->assertSee(route('divisions.show', $slug), false);
        }
        foreach (CompetitionTeam::pluck('slug') as $slug) {
            $response->assertSee(route('teams.show', $slug), false);
        }
    }
}
