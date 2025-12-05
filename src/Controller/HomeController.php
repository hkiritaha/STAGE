<?php

namespace App\Controller;

use App\Entity\Etudiant;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\Administrateur;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home2')]
    public function index(): Response
    {
        // Render the home page for everyone
        // Users can still access their dashboards through navigation
        return $this->render('home/index2.html.twig', [
            'controller_name' => 'Accueil',
        ]);
    }

    #[Route('/debug-auth', name: 'app_debug_auth', methods: ['GET'])]
    public function debugAuth(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return new Response('Aucun utilisateur connecté');
        }
        
        $info = [
            'email' => $user->getUserIdentifier(),
            'class' => get_class($user),
            'roles' => $user->getRoles(),
            'is_admin_entity' => $user instanceof \App\Entity\Administrateur,
            'is_etudiant_entity' => $user instanceof \App\Entity\Etudiant,
            'has_admin_role' => in_array('ROLE_ADMIN', $user->getRoles()),
            'has_user_role' => in_array('ROLE_USER', $user->getRoles()),
        ];
        
        return new Response(json_encode($info, JSON_PRETTY_PRINT), 200, ['Content-Type' => 'application/json']);
    }

    #[Route('/test-roles', name: 'app_test_roles', methods: ['GET'])]
    public function testRoles(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return new Response('Aucun utilisateur connecté');
        }
        
        $info = [
            'email' => $user->getUserIdentifier(),
            'roles' => $user->getRoles(),
            'class' => get_class($user),
            'is_admin' => $this->isGranted('ROLE_ADMIN'),
            'is_user' => $this->isGranted('ROLE_USER'),
        ];
        
        return new Response(json_encode($info, JSON_PRETTY_PRINT), 200, ['Content-Type' => 'application/json']);
    }

    #[Route('/create-test-admin', name: 'app_create_test_admin', methods: ['GET'])]
    public function createTestAdmin(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        // Check if test admin already exists
        $existingAdmin = $entityManager->getRepository(Administrateur::class)->findOneBy(['email' => 'admin@test.com']);
        
        if ($existingAdmin) {
            return new Response('Test admin already exists. Email: admin@test.com, Password: password123');
        }
        
        // Create test administrator
        $admin = new Administrateur();
        $admin->setNom('Admin');
        $admin->setPrenom('Test');
        $admin->setEmail('admin@test.com');
        $admin->setRoles(['ROLE_ADMIN']);
        
        // Hash the password
        $hashedPassword = $passwordHasher->hashPassword($admin, 'password123');
        $admin->setPassword($hashedPassword);
        
        $entityManager->persist($admin);
        $entityManager->flush();
        
        return new Response('Test admin created successfully! Email: admin@test.com, Password: password123');
    }

    #[Route('/create-test-user', name: 'app_create_test_user', methods: ['GET'])]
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

    #[Route('/create-admin', name: 'app_create_admin', methods: ['GET'])]
    public function createAdmin(EntityManagerInterface $entityManager): Response
    {
        // Check if admin already exists
        $existingAdmin = $entityManager->getRepository(\App\Entity\Administrateur::class)->findOneBy(['email' => 'admin@test.com']);
        
        if ($existingAdmin) {
            return new Response('Administrateur de test existe déjà : admin@test.com / password123', 200);
        }
        
        // Create admin user
        $admin = new \App\Entity\Administrateur();
        $admin->setEmail('admin@test.com');
        $admin->setPassword('$2y$13$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); // password123
        $admin->setNom('Admin');
        $admin->setPrenom('Test');
        $admin->setRoles(['ROLE_ADMIN']);
        
        $entityManager->persist($admin);
        $entityManager->flush();
        
        return new Response('Administrateur de test créé : admin@test.com / password123', 200);
    }

    #[Route('/home/{nom}', name: 'app_home')]
    public function index2($nom): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'Home Controller!',
            'nom' => $nom
        ]);
    }

    #[Route('/redirect', name: "app_redirect")]
    public function rediriger(){
        return $this->redirectToRoute('app_msg');
    }

    #[Route('/msg', name: 'app_msg')]
    public function msg(){
        return new Response('Ceci est un message simple');
    }
}
