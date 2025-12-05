<?php

namespace App\Controller;

use App\Entity\Administrateur;
use App\Form\AdministrateurType;
use App\Repository\AdministrateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Dompdf\Dompdf;
use Dompdf\Options;


#[Route('/administrateur')]
final class AdministrateurController extends AbstractController{
    
    /**
     * Vérifie si l'utilisateur connecté a les permissions administrateur
     */
    private function checkAdminPermissions(): ?Response
    {
        // Check if user is logged in
        if (!$this->getUser()) {
            $this->addFlash('error', 'Vous devez être connecté pour accéder à cette section.');
            return $this->redirectToRoute('app_login');
        }

        // Check if user has admin role
        $user = $this->getUser();
        $hasAdminRole = false;
        
        // Check roles based on user type
        if ($user instanceof \App\Entity\Administrateur) {
            $hasAdminRole = true;
        } elseif ($user instanceof \App\Entity\Etudiant) {
            $hasAdminRole = in_array('ROLE_ADMIN', $user->getRoles());
        }
        
        if (!$hasAdminRole) {
            // Return access denied page instead of redirecting
            return $this->render('security/access_denied.html.twig', [], new Response('', 403));
        }
        
        return null; // No redirect needed
    }

    #[Route(name: 'app_administrateur_index', methods: ['GET'])]
    public function index(Request $request, AdministrateurRepository $administrateurRepository, EntityManagerInterface $entityManager): Response
    {
        $redirect = $this->checkAdminPermissions();
        if ($redirect) {
            return $redirect;
        }

        $page = $request->query->getInt('page', 1);
        $limit = 5;

        // Use the safe method to get all administrators
        $allAdministrateurs = $administrateurRepository->findAllSafe();
        
        // Manual pagination
        $totalItems = count($allAdministrateurs);
        $totalPages = ceil($totalItems / $limit);
        $offset = ($page - 1) * $limit;
        
        // Get the current page of administrators
        $administrateurs = array_slice($allAdministrateurs, $offset, $limit);

        return $this->render('administrateur/index.html.twig', [
            'administrateurs' => $administrateurs,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ]);
    }

    #[Route('/new', name: 'app_administrateur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $redirect = $this->checkAdminPermissions();
        if ($redirect) {
            return $redirect;
        }

        $administrateur = new Administrateur();
        // Ensure roles are properly initialized
        $administrateur->setRoles(['ROLE_ADMIN']);
        
        $form = $this->createForm(AdministrateurType::class, $administrateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Double-check roles are set before persisting
            if (empty($administrateur->getRoles())) {
                $administrateur->setRoles(['ROLE_ADMIN']);
            }
            
            $entityManager->persist($administrateur);
            $entityManager->flush();

            return $this->redirectToRoute('app_administrateur_show', ['id' => $administrateur->getId()]);
        }

        return $this->render('administrateur/new.html.twig', [
            'administrateur' => $administrateur,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_administrateur_show', methods: ['GET'])]
    public function show($id, AdministrateurRepository $repo): Response
    {
        $redirect = $this->checkAdminPermissions();
        if ($redirect) {
            return $redirect;
        }

        $administrateur = $repo->find($id);

        if (!$administrateur) {
            $this->addFlash('danger', 'Administrateur introuvable.');
            return $this->redirectToRoute('app_administrateur_index');
        }

        return $this->render('administrateur/show.html.twig', [
            'administrateur' => $administrateur,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_administrateur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Administrateur $administrateur, EntityManagerInterface $entityManager): Response
    {
        $redirect = $this->checkAdminPermissions();
        if ($redirect) {
            return $redirect;
        }

        $form = $this->createForm(AdministrateurType::class, $administrateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_administrateur_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('administrateur/edit.html.twig', [
            'administrateur' => $administrateur,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_administrateur_delete', methods: ['POST'])]
    public function delete(Request $request, Administrateur $administrateur, EntityManagerInterface $entityManager): Response
    {
        $redirect = $this->checkAdminPermissions();
        if ($redirect) {
            return $redirect;
        }

        if ($this->isCsrfTokenValid('delete'.$administrateur->getId(), $request->request->get('_token'))) {
            $entityManager->remove($administrateur);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_administrateur_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/pdf', name: 'app_administrateur_pdf', methods: ['GET'])]
    public function pdf(Administrateur $administrateur): Response
    {
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($pdfOptions);

        $html = $this->renderView('administrateur/pdf.html.twig', [
            'administrateur' => $administrateur,
        ]);

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        $filename = 'administrateur_' . $administrateur->getId() . '.pdf';

        return new Response($dompdf->stream($filename, ["Attachment" => false]), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }



    #[Route('/fix-roles', name: 'app_fix_admin_roles', methods: ['GET'])]
    public function fixAdminRoles(EntityManagerInterface $entityManager): Response
    {
        // This is a temporary route to fix existing null roles
        try {
            $connection = $entityManager->getConnection();
            $sql = "UPDATE administrateur SET roles = '[\"ROLE_ADMIN\"]' WHERE roles IS NULL OR roles = ''";
            $stmt = $connection->prepare($sql);
            $result = $stmt->executeQuery();
            
            $this->addFlash('success', 'Rôles des administrateurs corrigés avec succès !');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de la correction des rôles : ' . $e->getMessage());
        }
        
        return $this->redirectToRoute('app_administrateur_index');
    }

    #[Route('/fix-database', name: 'app_fix_database', methods: ['GET'])]
    public function fixDatabase(EntityManagerInterface $entityManager): Response
    {
        try {
            $connection = $entityManager->getConnection();
            
            // Fix null roles
            $sql1 = "UPDATE administrateur SET roles = '[\"ROLE_ADMIN\"]' WHERE roles IS NULL OR roles = ''";
            $stmt1 = $connection->prepare($sql1);
            $stmt1->executeQuery();
            
            // Fix empty string roles
            $sql2 = "UPDATE administrateur SET roles = '[\"ROLE_ADMIN\"]' WHERE roles = '[]'";
            $stmt2 = $connection->prepare($sql2);
            $stmt2->executeQuery();
            
            $this->addFlash('success', 'Base de données corrigée avec succès ! Tous les administrateurs ont maintenant des rôles valides.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de la correction de la base de données : ' . $e->getMessage());
        }
        
        return $this->redirectToRoute('app_administrateur_index');
    }
}
