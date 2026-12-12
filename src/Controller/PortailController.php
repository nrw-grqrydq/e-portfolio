<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response {
    return $this->render('portail/cv.html.twig', [
        'title' => 'CV',
    ]);
    }
    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        return $this->render('portail/competences.html.twig', [
            'title' => 'Mes compétences'
        ]);
    }

    #[Route('/administrer', name: 'app_rt1')]
    public function rt1(): Response
    {
        return $this->render('portail/rt1.html.twig');
    }

    #[Route('/connecter', name: 'app_rt2')]
    public function r2(): Response
    {
        return $this->render('portail/rt2.html.twig');
    }

    #[Route('/programmer', name: 'app_rt3')]
    public function rt3(): Response
    {
        return $this->render('portail/rt3.html.twig');
    }
        
    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response {
    return $this->render('portail/accueil.html.twig', [
        'title' => 'Home',
    ]);
    }
    #[Route('/apropos', name: 'app_apropos')]
    public function apropos(): Response {
    return $this->render('portail/apropos.html.twig', [
        'title' => 'About',
    ]);
    }}
