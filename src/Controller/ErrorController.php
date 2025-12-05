<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ErrorController extends AbstractController
{
    #[Route('/access-denied', name: 'app_access_denied')]
    public function accessDenied(): Response
    {
        return $this->render('security/access_denied.html.twig');
    }

    #[Route('/unauthorized', name: 'app_unauthorized')]
    public function unauthorized(): Response
    {
        $this->addFlash('error', 'Vous devez être connecté pour accéder à cette page.');
        return $this->redirectToRoute('app_login');
    }
}







