<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Offremobilite;
use App\Entity\Universitepartenaire;
use App\Repository\CandidatureRepository;
use App\Repository\OffremobiliteRepository;
use App\Repository\UniversitepartenaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function index(
        OffremobiliteRepository $offremobiliteRepository,
        CandidatureRepository $candidatureRepository,
        UniversitepartenaireRepository $universitepartenaireRepository
    ): Response {
        // Statistiques principales
        $totalOffres = $offremobiliteRepository->count([]);
        $totalCandidatures = $candidatureRepository->count([]);
        $totalUniversites = $universitepartenaireRepository->count([]);
        
        // Candidatures par statut
        $candidaturesEnAttente = $candidatureRepository->count(['statut' => 'En attente']);
        $candidaturesAcceptees = $candidatureRepository->count(['statut' => 'Acceptée']);
        $candidaturesRefusees = $candidatureRepository->count(['statut' => 'Refusée']);
        
        // Offres actives vs expirées
        $offresActives = $offremobiliteRepository->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.date_limite > :now')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getSingleScalarResult();
        
        $offresExpirees = $totalOffres - $offresActives;
        
        // Candidatures récentes
        $candidaturesRecentes = $candidatureRepository->createQueryBuilder('c')
            ->join('c.etudiant', 'e')
            ->join('c.offre', 'o')
            ->select('c', 'e', 'o')
            ->orderBy('c.date_candidature', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
        
        // Statistiques par mois (pour les graphiques)
        $statsParMois = $this->getStatsParMois($candidatureRepository);
        
        return $this->render('admin/dashboard.html.twig', [
            'totalOffres' => $totalOffres,
            'totalCandidatures' => $totalCandidatures,
            'totalUniversites' => $totalUniversites,
            'candidaturesEnAttente' => $candidaturesEnAttente,
            'candidaturesAcceptees' => $candidaturesAcceptees,
            'candidaturesRefusees' => $candidaturesRefusees,
            'offresActives' => $offresActives,
            'offresExpirees' => $offresExpirees,
            'candidaturesRecentes' => $candidaturesRecentes,
            'statsParMois' => $statsParMois,
        ]);
    }
    
    #[Route('/candidatures', name: 'app_admin_candidatures')]
    public function candidatures(
        Request $request,
        CandidatureRepository $candidatureRepository
    ): Response {
        $statut = $request->query->get('statut', '');
        $page = $request->query->getInt('page', 1);
        $limit = 20;
        
        $queryBuilder = $candidatureRepository->createQueryBuilder('c')
            ->join('c.etudiant', 'e')
            ->join('c.offre', 'o')
            ->select('c', 'e', 'o');
        
        if ($statut) {
            $queryBuilder->andWhere('c.statut = :statut')
                ->setParameter('statut', $statut);
        }
        
        $queryBuilder->orderBy('c.date_candidature', 'DESC');
        
        $candidatures = $queryBuilder->getQuery()->getResult();
        
        // Pagination manuelle
        $total = count($candidatures);
        $totalPages = ceil($total / $limit);
        $offset = ($page - 1) * $limit;
        $candidatures = array_slice($candidatures, $offset, $limit);
        
        return $this->render('admin/candidatures.html.twig', [
            'candidatures' => $candidatures,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'currentStatut' => $statut,
            'total' => $total,
        ]);
    }
    
    #[Route('/candidature/{id}/accepter', name: 'app_admin_candidature_accepter', methods: ['POST'])]
    public function accepterCandidature(
        Candidature $candidature,
        EntityManagerInterface $entityManager
    ): Response {
        $candidature->setStatut('Acceptée');
        $entityManager->flush();
        
        $this->addFlash('success', 'Candidature acceptée avec succès !');
        
        return $this->redirectToRoute('app_admin_candidatures');
    }
    
    #[Route('/candidature/{id}/refuser', name: 'app_admin_candidature_refuser', methods: ['POST'])]
    public function refuserCandidature(
        Candidature $candidature,
        EntityManagerInterface $entityManager
    ): Response {
        $candidature->setStatut('Refusée');
        $entityManager->flush();
        
        $this->addFlash('warning', 'Candidature refusée.');
        
        return $this->redirectToRoute('app_admin_candidatures');
    }
    
    #[Route('/candidature/{id}/voir', name: 'app_admin_candidature_voir')]
    public function voirCandidature(Candidature $candidature): Response
    {
        return $this->render('admin/candidature_show.html.twig', [
            'candidature' => $candidature,
        ]);
    }
    
    private function getStatsParMois(CandidatureRepository $candidatureRepository): array
    {
        $stats = [];
        $currentYear = date('Y');
        
        for ($month = 1; $month <= 12; $month++) {
            $startDate = new \DateTime("$currentYear-$month-01");
            $endDate = new \DateTime("$currentYear-$month-" . $startDate->format('t'));
            
            $count = $candidatureRepository->createQueryBuilder('c')
                ->select('COUNT(c.id)')
                ->where('c.date_candidature >= :start')
                ->andWhere('c.date_candidature <= :end')
                ->setParameter('start', $startDate)
                ->setParameter('end', $endDate)
                ->getQuery()
                ->getSingleScalarResult();
            
            $stats[] = [
                'month' => $startDate->format('M'),
                'count' => $count,
            ];
        }
        
        return $stats;
    }
}
