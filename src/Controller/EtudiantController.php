<?php

namespace App\Controller;

use App\Entity\Offremobilite;
use App\Entity\Candidature;
use App\Entity\Etudiant;
use App\Repository\OffremobiliteRepository;
use App\Repository\CandidatureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/etudiant')]
#[IsGranted('ROLE_USER')]
final class EtudiantController extends AbstractController
{
    #[Route('/create-test-user', name: 'app_etudiant_create_test_user', methods: ['GET'])]
    public function createTestUser(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        // Check if test user already exists
        $existingUser = $entityManager->getRepository(Etudiant::class)->findOneBy(['email' => 'test@student.com']);
        
        if ($existingUser) {
            return new Response('Test user already exists. Email: test@student.com, Password: password123');
        }
        
        // Create test student
        $etudiant = new Etudiant();
        $etudiant->setNom('Test');
        $etudiant->setPrenom('Student');
        $etudiant->setEmail('test@student.com');
        $etudiant->setClasseActuelle('3A');
        $etudiant->setDepartement('Informatique');
        $etudiant->setOption('Développement Web');
        $etudiant->setMoyenneGenerale(15.5);
        $etudiant->setRoles(['ROLE_USER']);
        
        // Hash the password
        $hashedPassword = $passwordHasher->hashPassword($etudiant, 'password123');
        $etudiant->setPassword($hashedPassword);
        
        $entityManager->persist($etudiant);
        $entityManager->flush();
        
        return new Response('Test user created successfully! Email: test@student.com, Password: password123');
    }

    #[Route('/offres', name: 'app_etudiant_offres', methods: ['GET'])]
    public function viewOffers(OffremobiliteRepository $offremobiliteRepository, CandidatureRepository $candidatureRepository): Response
    {
        $offres = $offremobiliteRepository->findAll();
        $user = $this->getUser();
        
        // Get user's candidatures to check which offers they've already applied to
        $userCandidatures = [];
        if ($user) {
            $userCandidatures = $candidatureRepository->findBy(['etudiant' => $user]);
        }
        
        return $this->render('etudiant/offres.html.twig', [
            'offres' => $offres,
            'user_candidatures' => $userCandidatures,
        ]);
    }

    #[Route('/mes-candidatures', name: 'app_etudiant_candidatures', methods: ['GET'])]
    public function myApplications(CandidatureRepository $candidatureRepository): Response
    {
        $user = $this->getUser();
        $candidatures = $candidatureRepository->findBy(['etudiant' => $user], ['date_candidature' => 'DESC']);
        
        return $this->render('etudiant/mes_candidatures.html.twig', [
            'candidatures' => $candidatures,
        ]);
    }

    #[Route('/postuler/{id}', name: 'app_etudiant_postuler', methods: ['POST'])]
    public function applyToOffer(Offremobilite $offre, EntityManagerInterface $entityManager, CandidatureRepository $candidatureRepository): Response
    {
        $user = $this->getUser();
        
        // Check if user already applied to this offer
        $existingCandidature = $candidatureRepository->findOneBy([
            'etudiant' => $user,
            'offre' => $offre
        ]);
        
        if ($existingCandidature) {
            $this->addFlash('warning', 'Vous avez déjà postulé à cette offre.');
            return $this->redirectToRoute('app_etudiant_offres');
        }
        
        // Create new candidature
        $candidature = new Candidature();
        $candidature->setEtudiant($user);
        $candidature->setOffre($offre);
        $candidature->setDateCandidature(new \DateTime());
        $candidature->setStatut('En attente');
        
        $entityManager->persist($candidature);
        $entityManager->flush();
        
        $this->addFlash('success', 'Votre candidature a été soumise avec succès !');
        
        return $this->redirectToRoute('app_etudiant_offres');
    }

    #[Route('/dashboard', name: 'app_etudiant_dashboard', methods: ['GET'])]
    public function dashboard(CandidatureRepository $candidatureRepository): Response
    {
        $user = $this->getUser();
        $candidatures = $candidatureRepository->findBy(['etudiant' => $user], ['date_candidature' => 'DESC']);
        
        // Count candidatures by status
        $enAttente = 0;
        $acceptees = 0;
        $refusees = 0;
        
        foreach ($candidatures as $candidature) {
            switch ($candidature->getStatut()) {
                case 'En attente':
                    $enAttente++;
                    break;
                case 'Acceptée':
                    $acceptees++;
                    break;
                case 'Refusée':
                    $refusees++;
                    break;
            }
        }
        
        return $this->render('etudiant/dashboard.html.twig', [
            'candidatures' => $candidatures,
            'en_attente' => $enAttente,
            'acceptees' => $acceptees,
            'refusees' => $refusees,
        ]);
    }
}