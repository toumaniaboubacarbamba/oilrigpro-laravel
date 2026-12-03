<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public static function staticRoutesProvider(): array
    {
        $routes = [
            '/',
            '/about',
            '/team',
            '/faq',
            '/testimonial',
            '/contact',
            '/service',
            '/projects',
            '/blog',
            '/blog-2-columns-sidebar',
            '/blog-grid-2',
            '/blog-grid-3',
            '/blog-grid-4',
            '/blog-grid-overlay',
            '/blog-list',
            '/service/end-to-end-oil-and-gas-solutions',
            '/service/energy-project-planning-and-execution',
            '/service/oil-and-gas-supply-chain-solutions',
            '/service/offshore-oil-and-gas-support-services',
            '/service/field-engineering-and-technical-support',
            '/service/oil-and-gas-safety-compliance-services',
            '/projects/oil-and-gas-operations-overview',
            '/blog/oil-and-gas-operations-overview',
            '/blog/oil-exploration-and-drilling-operations-2',
            '/blog/upstream-oil-and-gas-operations',
            '/blog/pipeline-operations-in-oil-industry',
            '/blog/industrial-automation-in-oil-operations',
            '/blog/oil-exploration-and-drilling-operations',
            '/blog/energy-transportation-and-pipeline',
            '/blog/oil-and-gas-safety-operations',
            '/team/adam-lin',
            '/team/mei-tanaka',
            '/team/victor-ahmed',
            '/team/karen-blake',
            '/team/carlos-ramirez',
            '/team/david-morgan',
        ];

        $cases = [];
        foreach ($routes as $route) {
            $cases[$route] = [$route];
        }

        return $cases;
    }

    #[DataProvider('staticRoutesProvider')]
    public function test_all_site_pages_render_successfully(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertStatus(200);
        $response->assertSee('assets/css/app.css', false);
        $response->assertSee('assets/js/oilrigpro.js', false);
        $response->assertSee('class="lang-switch"', false);
        $response->assertSee('info@ces-ci.com', false);
        $response->assertSee('+225 05 96 00 00 00', false);
        $response->assertDontSee('info@oilrigpro.com', false);
        $this->assertSame(1, substr_count($response->getContent(), '<header class="site-header'));
        $this->assertDoesNotMatchRegularExpression('/["\'(]\/images\//', $response->getContent());
    }

    public function test_browser_titles_use_cranium_energy_services_brand(): void
    {
        $englishAbout = $this->withSession(['locale' => 'en'])->get('/about');

        $englishAbout->assertOk();
        $englishAbout->assertSee('<title>About us – Cranium Energy Services</title>', false);
    }

    public function test_home_service_cards_link_to_their_detail_pages(): void
    {
        $response = $this->withSession(['locale' => 'fr'])->get('/');

        $response->assertOk();
        $response->assertSee("Conseil Technique, Ingénierie & Gestion de Projet (Réalisation & Maturation d'Opportunités)");
        $response->assertSee("Services d'Ingénierie Spécialisés");
        $response->assertSee("Services Avancés d'Inspection & d'Intégrité Spécialisés");
        $response->assertSee('Inspection Spécialisée & Avancée des infrastructures');
        $response->assertSee("Nous accompagnons vos projets, de la maturation des opportunités aux études, à l'ingénierie et à la réalisation.");
        $response->assertSee("Nos équipes assurent les études, la conception technique et l'appui spécialisé aux projets énergétiques.");
        $response->assertSee('Nous inspectons les équipements et évaluons leur intégrité pour repérer les défauts et planifier les interventions.');
        $response->assertSee('Nous inspectons les installations pour détecter les anomalies et prioriser la maintenance des infrastructures.');
        $response->assertSee("LE FLEURON IVOIRIEN DE L'INDUSTRIE ÉNERGÉTIQUE");

        foreach ([
            'end-to-end-oil-and-gas-solutions',
            'energy-project-planning-and-execution',
            'oil-and-gas-supply-chain-solutions',
            'offshore-oil-and-gas-support-services',
        ] as $slug) {
            $response->assertSee('<a href="/service/'.$slug.'" class="svc-pic"', false);
            $response->assertSee('<a href="/service/'.$slug.'" class="svc-arrow"', false);
        }

        $response->assertDontSee('<a href="/service" class="svc-arrow"', false);
    }

    public function test_language_switcher_toggles_between_french_and_english(): void
    {
        $this->from('/')->get('/lang/fr')->assertRedirect('/');

        $frenchHome = $this->get('/');
        $frenchHome->assertStatus(200);
        $frenchHome->assertSee('<html lang="fr">', false);
        $frenchHome->assertSee('href="/lang/fr"', false);
        $frenchHome->assertSee('href="/lang/en"', false);
        $frenchHome->assertSee('Accueil');
        $frenchHome->assertSee('Nous contacter');
        $frenchHome->assertSee("L'ingénierie de l'avenir énergétique");
        $frenchHome->assertSee("Cranium Energy Services SARL (CES) est une société ivoirienne intégrée offrant des services d'ingénierie spécialisés sur toute la chaîne de valeur énergétique.");

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('À propos')
            ->assertSee('Notre équipe')
            ->assertSee('Cranium Energy Services SARL (CES)')
            ->assertSee('modèle de soutien au contenu local dans l\'industrie pétrolière en Côte d\'Ivoire');
        $this->get('/service')
            ->assertStatus(200)
            ->assertSee("Conseil Technique, Ingénierie & Gestion de Projet (Réalisation & Maturation d'Opportunités)")
            ->assertSee("Nous accompagnons vos projets, de la maturation des opportunités aux études, à l'ingénierie et à la réalisation.")
            ->assertSee("Nos équipes assurent les études, la conception technique et l'appui spécialisé aux projets énergétiques.")
            ->assertSee('Nous inspectons les équipements et évaluons leur intégrité pour repérer les défauts et planifier les interventions.')
            ->assertSee('Nous inspectons les installations pour détecter les anomalies et prioriser la maintenance des infrastructures.')
            ->assertSee('Nos ROV et UAV inspectent les ouvrages sous-marins et aériens, avec des interventions approuvées par les organismes de classe.')
            ->assertSee('Nous assurons la gestion des brides et le boulonnage à chaud, selon des procédures adaptées aux assemblages concernés.');
        $this->get('/projects')->assertStatus(200)->assertSee('Projets')->assertSee('Catégories');
        $this->get('/team')->assertStatus(200)->assertSee('Directeur exécutif');
        $this->get('/faq')->assertStatus(200)->assertSee('Nous trouver');
        $this->get('/testimonial')->assertStatus(200)->assertSee('Témoignages')->assertSee('Investisseur');
        $this->get('/contact')->assertStatus(200)->assertSee('Contactez-nous à tout moment');

        $this->from('/')->get('/lang/en')->assertRedirect('/');

        $englishHome = $this->get('/');
        $englishHome->assertStatus(200);
        $englishHome->assertSee('<html lang="en">', false);
        $englishHome->assertSee('Get In Touch');
        $englishHome->assertSee('Engineering the Energy Future');
        $englishHome->assertSee('THE IVORIAN FLAGSHIP OF THE ENERGY INDUSTRY');
        $englishHome->assertSee('Cranium Energy Services SARL (CES) is an integrated Ivorian company structured to deliver specialized engineering and related services across the energy value chain.');
        $englishHome->assertDontSee('OilRigPro is a globally recognized oil and gas services provider');
        $englishHome->assertSee('Storage Tank');
        $englishHome->assertSee('Technician with tablet');
        $englishHome->assertDontSee("LE FLEURON IVOIRIEN DE L'INDUSTRIE ÉNERGÉTIQUE");

        $englishAbout = $this->get('/about');
        $englishAbout->assertOk();
        $englishAbout->assertSee('Cranium Energy Services SARL (CES)');
        $englishAbout->assertSee('Local Content Model in Côte d’Ivoire');
        $englishAbout->assertDontSee('Modèle de contenu local en Côte d\'Ivoire');
    }

    public function test_service_details_translate_added_information_between_french_and_english(): void
    {
        $frenchServices = [
            '/service/energy-project-planning-and-execution' => [
                'Ingénierie et livraison rigoureuse de projets',
                'Des études de faisabilité',
                'Nos équipes pluridisciplinaires',
            ],
            '/service/oil-and-gas-supply-chain-solutions' => [
                'Logistique résiliente & mobilisation d\'équipements',
                'Nous assurons l\'approvisionnement mondial',
                'En coordonnant les fournisseurs',
            ],
            '/service/offshore-oil-and-gas-support-services' => [
                'Support maritime et plateformes dédié',
                'Accompagnement offshore complet',
                'Nos spécialistes offshore',
            ],
            '/service/field-engineering-and-technical-support' => [
                'Diagnostics sur site & optimisation des systèmes',
                'Des ingénieurs de terrain expérimentés',
                'Nous déployons des équipes techniques spécialisées',
            ],
            '/service/oil-and-gas-safety-compliance-services' => [
                'Audits HSE internationaux & gestion des risques',
                'Protection des personnels',
                'Nos ingénieurs HSE',
            ],
        ];

        foreach ($frenchServices as $uri => $expectedText) {
            $response = $this->withSession(['locale' => 'fr'])->get($uri);

            $response->assertOk();
            foreach ($expectedText as $text) {
                $response->assertSee($text);
            }
        }

        $this->getJson('/lang/en')->assertOk();

        $englishServices = [
            '/service/energy-project-planning-and-execution' => [
                'Disciplined Project Engineering & Delivery',
                'From feasibility studies',
                'Our multidisciplinary planning teams',
            ],
            '/service/oil-and-gas-supply-chain-solutions' => [
                'Resilient Logistics & Equipment Mobilization',
                'We manage global sourcing',
                'By aligning vendor networks',
            ],
            '/service/offshore-oil-and-gas-support-services' => [
                'Dedicated Marine & Platform Support',
                'Comprehensive offshore support',
                'Our offshore specialists',
            ],
            '/service/field-engineering-and-technical-support' => [
                'On-Site Diagnostics & Systems Optimization',
                'Experienced field engineers',
                'We deploy specialized technical teams',
            ],
            '/service/oil-and-gas-safety-compliance-services' => [
                'International HSE Audits & Risk Governance',
                'Protecting personnel',
                'Our HSE engineers',
            ],
        ];

        foreach ($englishServices as $uri => $expectedText) {
            $response = $this->get($uri);

            $response->assertOk();
            foreach ($expectedText as $text) {
                $response->assertSee($text);
            }
        }
    }

    public function test_language_switcher_supports_json_requests_without_redirect(): void
    {
        $this->getJson('/lang/fr')
            ->assertStatus(200)
            ->assertJson(['locale' => 'fr']);

        $this->get('/')->assertSee('<html lang="fr">', false);

        $this->getJson('/lang/en')
            ->assertStatus(200)
            ->assertJson(['locale' => 'en']);
    }

    public function test_invalid_language_returns_not_found(): void
    {
        $this->get('/lang/es')->assertStatus(404);
    }

    public function test_removed_home_variants_and_unknown_routes_return_not_found(): void
    {
        $this->get('/home-2')->assertStatus(404);
        $this->get('/home-3')->assertStatus(404);
        $this->get('/home-4')->assertStatus(404);
        $this->get('/home-5')->assertStatus(404);
        $this->get('/landing-page')->assertStatus(404);
        $this->get('/services-default')->assertStatus(404);
        $this->get('/service-classic-pro')->assertStatus(404);
        $this->get('/service-classic-style')->assertStatus(404);
        $this->get('/service-modern-style')->assertStatus(404);
        $this->get('/portfolio')->assertStatus(404);
        $this->get('/portfolio/petro-vision')->assertStatus(404);
        $this->get('/portfolio-grid-2')->assertStatus(404);
        $this->get('/portfolio-grid-3')->assertStatus(404);
        $this->get('/portfolio-grid-4')->assertStatus(404);
        $this->get('/page-inexistante')->assertStatus(404);
        $this->get('/service/inexistant')->assertStatus(404);
        $this->get('/portfolio/inexistant')->assertStatus(404);
        $this->get('/blog/inexistant')->assertStatus(404);
        $this->get('/team/inexistant')->assertStatus(404);
    }
}
