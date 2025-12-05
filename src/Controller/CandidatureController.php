<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Offremobilite;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/candidature')]
class CandidatureController extends AbstractController
{
    #[Route('/new/{offre_id}', name: 'app_candidature_new')]
    public function new(Request $request, EntityManagerInterface $entityManager, int $offre_id): Response
    {
        $offre = $entityManager->getRepository(Offremobilite::class)->find($offre_id);
        
        if (!$offre) {
            throw $this->createNotFoundException('Offre de mobilité non trouvée');
        }
        
        $candidature = new Candidature();
        $candidature->setDateCandidature(new \DateTime());
        $candidature->setOffre($offre);
        $candidature->setStatut('En attente');
        
        // Get the current user (assuming it's an Etudiant)
        $etudiant = $this->getUser();
        if (!$etudiant) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour postuler');
        }
        
        $candidature->setEtudiant($etudiant);
        
        $entityManager->persist($candidature);
        $entityManager->flush();
        
        $this->addFlash('success', 'Votre candidature a été soumise avec succès!');
        
        return $this->redirectToRoute('app_offremobilite_show', ['id' => $offre_id]);
    }
}