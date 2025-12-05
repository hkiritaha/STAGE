<?php

namespace App\Controller;

use App\Entity\Universitepartenaire;
use App\Form\UniversitepartenaireType;
use App\Repository\UniversitepartenaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/universitepartenaire')]
final class UniversitepartenaireController extends AbstractController
{
    #[Route(name: 'app_universitepartenaire_index', methods: ['GET'])]
    public function index(UniversitepartenaireRepository $universitepartenaireRepository): Response
    {
        return $this->render('universitepartenaire/index.html.twig', [
            'universitepartenaires' => $universitepartenaireRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_universitepartenaire_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $universitepartenaire = new Universitepartenaire();
        $form = $this->createForm(UniversitepartenaireType::class, $universitepartenaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($universitepartenaire);
            $entityManager->flush();

            return $this->redirectToRoute('app_universitepartenaire_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('universitepartenaire/new.html.twig', [
            'universitepartenaire' => $universitepartenaire,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_universitepartenaire_show', methods: ['GET'])]
    public function show(Universitepartenaire $universitepartenaire): Response
    {
        return $this->render('universitepartenaire/show.html.twig', [
            'universitepartenaire' => $universitepartenaire,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_universitepartenaire_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Universitepartenaire $universitepartenaire, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UniversitepartenaireType::class, $universitepartenaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_universitepartenaire_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('universitepartenaire/edit.html.twig', [
            'universitepartenaire' => $universitepartenaire,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_universitepartenaire_delete', methods: ['POST'])]
    public function delete(Request $request, Universitepartenaire $universitepartenaire, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$universitepartenaire->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($universitepartenaire);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_universitepartenaire_index', [], Response::HTTP_SEE_OTHER);
    }
}