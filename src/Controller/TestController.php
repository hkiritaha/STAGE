<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Etudiant;
use App\Entity\Offremobilite;
use App\Entity\Universitepartenaire;
use App\Repository\CandidatureRepository;
use App\Repository\EtudiantRepository;
use App\Repository\OffremobiliteRepository;
use App\Repository\UniversitepartenaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/test')]
class TestController extends AbstractController
{
    #[Route('/create-candidatures', name: 'app_test_create_candidatures')]
    public function createCandidatures(
        CandidatureRepository $candidatureRepository,
        EtudiantRepository $etudiantRepository,
        OffremobiliteRepository $offremobiliteRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier s'il y a déjà des candidatures
        $existingCandidatures = $candidatureRepository->count([]);
        if ($existingCandidatures > 0) {
            $this->addFlash('info', 'Des candidatures existent déjà. Aucune nouvelle candidature créée.');
            return $this->redirectToRoute('app_admin_dashboard');
        }

        // Récupérer les étudiants et offres existants
        $etudiants = $etudiantRepository->findAll();
        $offres = $offremobiliteRepository->findAll();

        if (empty($etudiants) || empty($offres)) {
            $this->addFlash('warning', 'Aucun étudiant ou offre trouvé. Créez d\'abord des étudiants et des offres.');
            return $this->redirectToRoute('app_admin_dashboard');
        }

        // Créer des candidatures de test
        $statuts = ['En attente', 'Acceptée', 'Refusée'];
        $candidaturesCreees = 0;

        for ($i = 0; $i < 15; $i++) {
            $candidature = new Candidature();
            
            // Sélectionner aléatoirement un étudiant et une offre
            $etudiant = $etudiants[array_rand($etudiants)];
            $offre = $offres[array_rand($offres)];
            
            $candidature->setEtudiant($etudiant);
            $candidature->setOffre($offre);
            
            // Assigner un statut aléatoire
            $statut = $statuts[array_rand($statuts)];
            $candidature->setStatut($statut);
            
            // Date de candidature aléatoire dans les 30 derniers jours
            $dateCandidature = new \DateTime();
            $dateCandidature->modify('-' . rand(0, 30) . ' days');
            $candidature->setDateCandidature($dateCandidature);
            
            $entityManager->persist($candidature);
            $candidaturesCreees++;
        }

        // Flush toutes les candidatures
        $entityManager->flush();

        $this->addFlash('success', $candidaturesCreees . ' candidatures de test ont été créées avec succès !');

        return $this->redirectToRoute('app_admin_dashboard');
    }

    #[Route('/create-test-data', name: 'app_test_create_data')]
    public function createTestData(
        EtudiantRepository $etudiantRepository,
        UniversitepartenaireRepository $universitepartenaireRepository,
        OffremobiliteRepository $offremobiliteRepository,
        CandidatureRepository $candidatureRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // Vérifier s'il y a déjà des données
        $existingEtudiants = $etudiantRepository->count([]);
        $existingUniversites = $universitepartenaireRepository->count([]);
        $existingOffres = $offremobiliteRepository->count([]);
        $existingCandidatures = $candidatureRepository->count([]);

        if ($existingEtudiants > 0 && $existingUniversites > 0 && $existingOffres > 0 && $existingCandidatures > 0) {
            $this->addFlash('info', 'Des données de test existent déjà.');
            return $this->redirectToRoute('app_admin_dashboard');
        }

        // Créer des universités partenaires de test
        $universites = [];
        $pays = ['France', 'Allemagne', 'Espagne', 'Italie', 'Canada', 'Australie'];
        $noms = ['Université de Paris', 'Université de Berlin', 'Université de Madrid', 'Université de Rome', 'Université de Toronto', 'Université de Sydney'];

        for ($i = 0; $i < 6; $i++) {
            $universite = new Universitepartenaire();
            $universite->setNom($noms[$i]);
            $universite->setPays($pays[$i]);
            $universite->setSiteWeb('https://www.' . strtolower(str_replace(' ', '', $noms[$i])) . '.edu');
            
            $entityManager->persist($universite);
            $universites[] = $universite;
        }

        // Créer des étudiants de test
        $etudiants = [];
        $noms = ['Dupont', 'Martin', 'Bernard', 'Petit', 'Robert', 'Richard', 'Durand', 'Moreau', 'Simon', 'Michel'];
        $prenoms = ['Jean', 'Marie', 'Pierre', 'Sophie', 'Paul', 'Claire', 'François', 'Isabelle', 'Michel', 'Catherine'];

        for ($i = 0; $i < 10; $i++) {
            $etudiant = new Etudiant();
            $etudiant->setNom($noms[$i]);
            $etudiant->setPrenom($prenoms[$i]);
            $etudiant->setEmail($prenoms[$i] . '.' . $noms[$i] . '@student.com');
            $etudiant->setPassword('password123');
            $etudiant->setClasseActuelle('Licence ' . rand(1, 3));
            $etudiant->setDepartement(['Informatique', 'Mathématiques', 'Physique', 'Chimie', 'Biologie'][array_rand(['Informatique', 'Mathématiques', 'Physique', 'Chimie', 'Biologie'])]);
            $etudiant->setOption(['Option A', 'Option B', 'Option C'][array_rand(['Option A', 'Option B', 'Option C'])]);
            $etudiant->setMoyenneGenerale(rand(1000, 2000) / 100);
            
            $entityManager->persist($etudiant);
            $etudiants[] = $etudiant;
        }

        // Créer des offres de mobilité de test
        $offres = [];
        $titres = [
            'Échange Erasmus+ en Informatique',
            'Programme d\'échange en Commerce International',
            'Mobilité en Sciences de l\'Ingénieur',
            'Échange linguistique en Langues',
            'Programme de recherche en Biologie',
            'Échange culturel en Arts',
            'Mobilité en Économie et Gestion',
            'Programme d\'échange en Droit',
            'Échange en Sciences Sociales',
            'Mobilité en Médecine'
        ];

        for ($i = 0; $i < 10; $i++) {
            $offre = new Offremobilite();
            $offre->setTitre($titres[$i]);
            $offre->setDescription('Description détaillée de l\'offre de mobilité ' . ($i + 1) . '. Cette offre permet aux étudiants de découvrir une nouvelle culture et d\'enrichir leur parcours académique.');
            $offre->setUniversitePartenaire($universites[array_rand($universites)]);
            $offre->setDateLimite(new \DateTime('+' . rand(30, 180) . ' days'));
            $offre->setLienFormulaire('https://forms.example.com/mobilite-' . ($i + 1));
            
            $entityManager->persist($offre);
            $offres[] = $offre;
        }

        // Créer des candidatures de test
        $statuts = ['En attente', 'Acceptée', 'Refusée'];
        
        for ($i = 0; $i < 20; $i++) {
            $candidature = new Candidature();
            
            $candidature->setEtudiant($etudiants[array_rand($etudiants)]);
            $candidature->setOffre($offres[array_rand($offres)]);
            $candidature->setStatut($statuts[array_rand($statuts)]);
            
            // Date de candidature aléatoire dans les 60 derniers jours
            $dateCandidature = new \DateTime();
            $dateCandidature->modify('-' . rand(0, 60) . ' days');
            $candidature->setDateCandidature($dateCandidature);
            
            $entityManager->persist($candidature);
        }

        // Flush toutes les données
        $entityManager->flush();

        $this->addFlash('success', 'Données de test créées avec succès ! 6 universités, 10 étudiants, 10 offres et 20 candidatures ont été ajoutés.');

        return $this->redirectToRoute('app_admin_dashboard');
    }

    #[Route('/clear-candidatures', name: 'app_test_clear_candidatures')]
    public function clearCandidatures(CandidatureRepository $candidatureRepository): Response
    {
        $connection = $candidatureRepository->getEntityManager()->getConnection();
        $connection->executeQuery('DELETE FROM candidature');
        
        $this->addFlash('warning', 'Toutes les candidatures ont été supprimées.');

        return $this->redirectToRoute('app_admin_dashboard');
    }
}
