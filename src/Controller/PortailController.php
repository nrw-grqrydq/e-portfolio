<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response {
    return $this->render('portail/cv.html.twig', [
        'title' => 'Mon CV',
        'age' => 19,
    ]);
    }
    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response {
    return $this->render('portail/accueil.html.twig', [
        'title' => 'Mon CV',
        'age' => 19,
    ]);
    }
    #[Route('/apropos', name: 'app_apropos')]
    public function apropos(): Response {
    return $this->render('portail/apropos.html.twig', [
        'title' => 'Mon CV',
        'age' => 19,
    ]);
    }}
