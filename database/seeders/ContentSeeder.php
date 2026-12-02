<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\HomeSlide;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Service::query()->delete();

        $services = [
            [
                'Conseil Technique, Ingénierie & Gestion de Projet',
                'Réalisation et maturation d’opportunités avec conseil technique et gestion de projet.',
                'Accompagnement technique et organisationnel pour la réalisation, la maturation et l’exécution des opportunités industrielles.',
                ['Conseil technique', 'Gestion de projet', 'Réalisation d’opportunités', 'Maturation de projets'],
            ],
            [
                'Services d’Ingénierie Spécialisés',
                'Expertises d’ingénierie adaptées aux actifs pétroliers, gaziers et industriels.',
                'Solutions d’ingénierie spécialisées conçues pour optimiser la performance, maîtriser les risques et soutenir les opérations en amont, intermédiaire et aval.',
                ['Ingénierie spécialisée', 'Optimisation des actifs', 'Études techniques', 'Support opérationnel'],
            ],
            [
                'Inspection & Intégrité Spécialisées',
                'Évaluation avancée de l’intégrité des infrastructures et des équipements.',
                'Services d’inspection spécialisés pour préserver la fiabilité des actifs, prévenir les défaillances et garantir leur conformité tout au long de leur cycle de vie.',
                ['Inspection avancée', 'Gestion de l’intégrité', 'Évaluation des actifs', 'Prévention des défaillances'],
            ],
            [
                'Inspection Sous-Marine Avancée',
                'Inspection spécialisée des pipelines, coques, amarrages et systèmes sous-marins.',
                'Inspection des infrastructures sous-marines incluant pipelines, coques, amarrages, colonnes montantes, tuyauteries, récipients sous pression et échangeurs de chaleur.',
                ['Pipelines sous-marins', 'Inspection de coques', 'Amarrages', 'Colonnes montantes'],
            ],
            [
                'Inspection Robotique ROV, UAV & par Classe',
                'Inspection robotique sous-marine, aérienne et approuvée par classe.',
                'Déploiement de solutions ROV, UAV et inspections approuvées par les organismes de classe pour améliorer la sécurité, la précision et l’efficacité des interventions.',
                ['Inspection ROV', 'Inspection UAV', 'Approuvée par classe', 'Interventions à distance'],
            ],
            [
                'Gestion des Brides par Boulonnage à Chaud',
                'Maîtrise sûre des assemblages boulonnés critiques avec procédures spécialisées.',
                'Gestion des brides et boulonnage à chaud réalisée selon des méthodes rigoureuses, adaptées aux environnements industriels exigeants.',
                ['Boulonnage à chaud', 'Gestion des brides', 'Préparation des interventions', 'Contrôle qualité'],
            ],
            [
                'Automatisation, Contrôle & Instrumentation',
                'Conception, intégration et maintenance des systèmes de contrôle industriels.',
                'Solutions d’automatisation, systèmes de contrôle et instrumentation pour améliorer la supervision, la disponibilité et la performance des installations.',
                ['Automatisation', 'Systèmes de contrôle', 'Instrumentation', 'Supervision industrielle'],
            ],
            [
                'Achats & Gestion de la Chaîne d’Approvisionnement',
                'Un partenaire de confiance pour les achats et la chaîne d’approvisionnement.',
                'Gestion stratégique des achats, approvisionnements et partenaires afin d’assurer la disponibilité des équipements, la maîtrise des coûts et la continuité des opérations.',
                ['Achats stratégiques', 'Approvisionnement', 'Gestion fournisseurs', 'Chaîne logistique'],
            ],
            [
                'Formation & Soutien aux Opérations et à la Maintenance',
                'Développement des compétences locales et soutien qualifié aux opérations.',
                'Formation du capital humain, main-d’œuvre qualifiée ou non qualifiée, soutien aux opérations et maintien de la performance des actifs en mer comme à terre.',
                ['Formation technique', 'Capital humain', 'Main-d’œuvre qualifiée', 'Maintenance et opérations'],
            ],
        ];

        foreach ($services as $index => [$title, $shortDescription, $description, $features]) {
            Service::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'short_description' => $shortDescription,
                'description' => $description,
                'features' => $features,
                'image' => '/images/ces-services.png',
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        TeamMember::query()->delete();
        Testimonial::query()->delete();

        Post::query()->delete();

        $posts = [
            'CES, fleuron ivoirien de l’industrie énergétique',
            'Le contenu local au cœur du développement national',
            'Excellence opérationnelle, qualité et sécurité',
            'Notre engagement environnemental, social et de gouvernance',
        ];

        foreach ($posts as $index => $title) {
            Post::updateOrCreate(['title' => $title], [
                'slug' => Str::slug($title),
                'excerpt' => 'Actualités et engagements de Cranium Energy Services SARL.',
                'content' => 'CES soutient les secteurs pétrolier et gazier avec des solutions techniques innovantes, économiquement performantes et responsables.',
                'category' => 'CES',
                'published_at' => now()->subDays(count($posts) - $index),
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        Faq::query()->delete();

        $faqs = [
            ['Quel est l’objectif de CES ?', 'Être le modèle de soutien au contenu local dans l’industrie pétrolière ivoirienne.'],
            ['Quels domaines couvre CES ?', 'Le conseil technique, l’ingénierie, la gestion de projet, l’inspection, l’intégration, les achats, la formation et la maintenance.'],
            ['Quelles normes CES s’engage-t-il à respecter ?', 'ISO 9001, ISO 14001, OHSAS 18001 et les exigences du système intégré QSHE de Cranium.'],
            ['Comment CES contribue-t-il au développement local ?', 'En favorisant les professionnels ivoiriens qualifiés, le transfert de compétences et les sous-traitants locaux.'],
        ];

        foreach ($faqs as $index => [$question, $answer]) {
            Faq::updateOrCreate(['question' => $question], [
                'answer' => $answer,
                'category' => 'CES',
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        Partner::query()->delete();

        foreach ([
            'Cranium Engineering',
            'Ofserv Nigeria Limited',
        ] as $index => $name) {
            Partner::create([
                'name' => $name,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        HomeSlide::query()->delete();

        foreach ([
            ['LE FLEURON IVOIRIEN DE L’INDUSTRIE ÉNERGÉTIQUE', 'Excellence locale au service de l’énergie', 'ces-hero-1.png'],
            ['CONTENU LOCAL & TRANSFERT DE COMPÉTENCES', 'Accélérer le développement des champs', 'ces-hero-2.png'],
            ['SÉCURITÉ, QUALITÉ & RESPONSABILITÉ', 'Des solutions durables pour nos partenaires', 'ces-hero-1.png'],
        ] as $index => [$eyebrow, $title, $image]) {
            HomeSlide::create([
                'eyebrow' => $eyebrow,
                'title' => $title,
                'image' => '/images/' . $image,
                'button_text' => 'Nous contacter',
                'button_url' => '/contact',
                'count' => null,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
