<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_affiche_seulement_les_projets_publies(): void
    {
        Project::create(['title' => 'Projet Visible', 'is_published' => true]);
        Project::create(['title' => 'Projet Secret', 'is_published' => false]);

        $this->get('/portfolio')
            ->assertOk()
            ->assertSee('Projet Visible')
            ->assertDontSee('Projet Secret');
    }

    public function test_le_slug_est_genere_automatiquement(): void
    {
        $project = Project::create(['title' => 'Mon Super Projet']);

        $this->assertSame('mon-super-projet', $project->slug);
    }

    public function test_un_projet_non_publie_renvoie_404(): void
    {
        $project = Project::create(['title' => 'Brouillon', 'is_published' => false]);

        $this->get('/portfolio/' . $project->slug)->assertNotFound();
    }

    public function test_la_liste_admin_exige_une_connexion(): void
    {
        $this->get('/admin/projects')->assertRedirect();
    }

    public function test_un_admin_voit_la_liste_des_projets(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/projects')
            ->assertOk();
    }
}
