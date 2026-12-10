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
        'title' => 'Mon CV',
    ]);
    }
    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response {
    return $this->render('portail/accueil.html.twig', [
        'title' => 'Mon CV',
    ]);
    }
    #[Route('/apropos', name: 'app_apropos')]
    public function apropos(): Response {
    return $this->render('portail/apropos.html.twig', [
        'title' => 'Mon CV',
    ]);
    }}
