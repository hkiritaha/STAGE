<?php

namespace App\Controller;

use App\Entity\Offremobilite;
use App\Form\OffremobiliteType;
use App\Repository\OffremobiliteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/offremobilite')]
final class OffremobiliteController extends AbstractController{
    #[Route(name: 'app_offremobilite_index', methods: ['GET'])]
    public function index(OffremobiliteRepository $offremobiliteRepository): Response
    {
        return $this->render('offremobilite/index.html.twig', [
            'offremobilites' => $offremobiliteRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_offremobilite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $offremobilite = new Offremobilite();
        $form = $this->createForm(OffremobiliteType::class, $offremobilite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($offremobilite);
            $entityManager->flush();

            return $this->redirectToRoute('app_offremobilite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('offremobilite/new.html.twig', [
            'offremobilite' => $offremobilite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_offremobilite_show', methods: ['GET'])]
    public function show(Offremobilite $offremobilite): Response
    {
        return $this->render('offremobilite/show.html.twig', [
            'offremobilite' => $offremobilite,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_offremobilite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Offremobilite $offremobilite, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(OffremobiliteType::class, $offremobilite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_offremobilite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('offremobilite/edit.html.twig', [
            'offremobilite' => $offremobilite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_offremobilite_delete', methods: ['POST'])]
    public function delete(Request $request, Offremobilite $offremobilite, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$offremobilite->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($offremobilite);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_offremobilite_index', [], Response::HTTP_SEE_OTHER);
    }
}
