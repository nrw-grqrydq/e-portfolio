<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        $downloadDirectory = $this->getParameter('kernel.project_dir') . '/public/downloads';

        return $this->render('portail/cv.html.twig', [
            'title' => 'CV',
            'cvDownloads' => [
                'pdf' => is_file($downloadDirectory . '/cv.pdf'),
                'docx' => is_file($downloadDirectory . '/cv.docx'),
            ],
        ]);
    }

    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        return $this->render('portail/competences.html.twig', [
            'title' => 'Mes compétences',
            'competences' => $this->getCompetences(),
        ]);
    }

    #[Route('/administrer', name: 'app_rt1')]
    public function rt1(): Response
    {
        return $this->render('portail/rt1.html.twig', [
            'title' => 'RT1 — Réseaux',
            'competence' => $this->getCompetences()[0],
            'competences' => $this->getCompetences(),
        ]);
    }

    #[Route('/connecter', name: 'app_rt2')]
    public function rt2(): Response
    {
        return $this->render('portail/rt2.html.twig', [
            'title' => 'RT2 — Transmissions et ToIP',
            'competence' => $this->getCompetences()[1],
            'competences' => $this->getCompetences(),
        ]);
    }

    #[Route('/programmer', name: 'app_rt3')]
    public function rt3(): Response
    {
        return $this->render('portail/rt3.html.twig', [
            'title' => 'RT3 — Informatique',
            'competence' => $this->getCompetences()[2],
            'competences' => $this->getCompetences(),
        ]);
    }

    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig', [
            'title' => 'Accueil',
            'competences' => $this->getCompetences(),
        ]);
    }

    #[Route('/apropos', name: 'app_apropos')]
    public function apropos(): Response
    {
        return $this->render('portail/apropos.html.twig', [
            'title' => 'À propos',
        ]);
    }

    private function getCompetences(): array
    {
        $competences = [
            [
                'id' => 'rt1',
                'image' => 'r103b.jpg',
                'titre' => 'Administrer les réseaux et l’Internet',
                'description' => 'Réseau local, systèmes et postes clients.',
                'ac' => [
                    'AC11.01' => ['titre' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications', 'auto_evaluation' => null],
                    'AC11.02' => ['titre' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet', 'auto_evaluation' => null],
                    'AC11.03' => ['titre' => 'Configurer les fonctions de base du réseau local', 'auto_evaluation' => 4],
                    'AC11.04' => ['titre' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis', 'auto_evaluation' => null],
                    'AC11.05' => ['titre' => 'Savoir identifier les dysfonctionnements du réseau local', 'auto_evaluation' => null],
                    'AC11.06' => ['titre' => 'Installer un poste client, expliquer la procédure mise en place', 'auto_evaluation' => null],
                ],
            ],
            [
                'id' => 'rt2',
                'image' => 'r104.png',
                'titre' => 'Connecter les entreprises et les usagers',
                'description' => 'Signaux, transmissions et ToIP.',
                'ac' => [
                    'AC12.01' => ['titre' => 'Mesurer et analyser les signaux', 'auto_evaluation' => 3],
                    'AC12.02' => ['titre' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement', 'auto_evaluation' => null],
                    'AC12.03' => ['titre' => 'Déployer des supports de transmission', 'auto_evaluation' => null],
                    'AC12.04' => ['titre' => 'Connecter les systèmes de ToIP', 'auto_evaluation' => null],
                    'AC12.05' => ['titre' => 'Communiquer avec un tiers (client, collaborateur...) et adapter son discours et sa langue à son interlocuteur', 'auto_evaluation' => null],
                ],
            ],
            [
                'id' => 'rt3',
                'image' => 'r101b.png',
                'titre' => 'Créer des outils et des applications informatiques pour les R&T',
                'description' => 'Programmation, web et données.',
                'ac' => [
                    'AC13.01' => ['titre' => 'Utiliser un système informatique et ses outils', 'auto_evaluation' => 4],
                    'AC13.02' => ['titre' => 'Lire, exécuter, corriger et modifier un programme', 'auto_evaluation' => null],
                    'AC13.03' => ['titre' => 'Traduire un algorithme, dans un langage et pour un environnement donné', 'auto_evaluation' => 3],
                    'AC13.04' => ['titre' => 'Connaître l’architecture et les technologies d’un site Web', 'auto_evaluation' => null],
                    'AC13.05' => ['titre' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix', 'auto_evaluation' => null],
                    'AC13.06' => ['titre' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif', 'auto_evaluation' => null],
                ],
            ],
        ];

        foreach ($competences as &$competence) {
            $competence['documented'] = array_filter($competence['ac'], fn (array $ac) => $ac['auto_evaluation']);
        }

        return $competences;
    }
}
