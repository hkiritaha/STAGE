<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Administrateur;
use App\Form\EtudiantRegistrationType;
use App\Form\AdministrateurRegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class RegistrationController extends AbstractController
{
    private UserPasswordHasherInterface $passwordHasher;
    private TokenStorageInterface $tokenStorage;
    private EntityManagerInterface $entityManager;

    public function __construct(
        UserPasswordHasherInterface $passwordHasher,
        TokenStorageInterface $tokenStorage,
        EntityManagerInterface $entityManager
    ) {
        $this->passwordHasher = $passwordHasher;
        $this->tokenStorage = $tokenStorage;
        $this->entityManager = $entityManager;
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request): Response
    {
        return $this->render('registration/register.html.twig');
    }

    #[Route('/register/student', name: 'app_register_student')]
    public function registerStudent(Request $request): Response
    {
        $etudiant = new Etudiant();
        $form = $this->createForm(EtudiantRegistrationType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hash the password
            $hashedPassword = $this->passwordHasher->hashPassword($etudiant, $etudiant->getPassword());
            $etudiant->setPassword($hashedPassword);
            
            // Set default role
            $etudiant->setRoles(['ROLE_USER']);
            
            // Set default values if not provided
            if (!$etudiant->getClasseActuelle()) {
                $etudiant->setClasseActuelle('3A');
            }
            if (!$etudiant->getDepartement()) {
                $etudiant->setDepartement('Informatique');
            }
            if (!$etudiant->getOption()) {
                $etudiant->setOption('Développement Web');
            }
            if (!$etudiant->getMoyenneGenerale()) {
                $etudiant->setMoyenneGenerale(15.0);
            }

            $this->entityManager->persist($etudiant);
            $this->entityManager->flush();

            // Auto-login after registration
            $token = new UsernamePasswordToken($etudiant, 'main', $etudiant->getRoles());
            $this->tokenStorage->setToken($token);

            $this->addFlash('success', 'Compte étudiant créé avec succès ! Vous êtes maintenant connecté.');
            return $this->redirectToRoute('app_etudiant_dashboard');
        }

        return $this->render('registration/register_student.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/register/admin', name: 'app_register_admin')]
    public function registerAdmin(Request $request): Response
    {
        $admin = new Administrateur();
        $form = $this->createForm(AdministrateurRegistrationType::class, $admin);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hash the password
            $hashedPassword = $this->passwordHasher->hashPassword($admin, $admin->getPassword());
            $admin->setPassword($hashedPassword);
            
            // Set admin role
            $admin->setRoles(['ROLE_ADMIN']);

            $this->entityManager->persist($admin);
            $this->entityManager->flush();

            // Auto-login after registration
            $token = new UsernamePasswordToken($admin, 'main', $admin->getRoles());
            $this->tokenStorage->setToken($token);

            $this->addFlash('success', 'Compte administrateur créé avec succès ! Vous êtes maintenant connecté.');
            return $this->redirectToRoute('app_administrateur_index');
        }

        return $this->render('registration/register_admin.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}
