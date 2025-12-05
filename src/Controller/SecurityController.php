<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Administrateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class SecurityController extends AbstractController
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

    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(Request $request, AuthenticationUtils $authenticationUtils): Response
    {
        // Handle form submission
        if ($request->isMethod('POST')) {
            $email = $request->request->get('_username');
            $password = $request->request->get('_password');
            
            if ($email && $password) {
                // Try to authenticate the user
                $user = $this->authenticateUser($email, $password);
                
                if ($user) {
                    // Create and set the authentication token
                    $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
                    $this->tokenStorage->setToken($token);
                    
                    $this->addFlash('success', 'Connexion réussie !');
                    
                    // Redirect based on user role
                    if (in_array('ROLE_ADMIN', $user->getRoles())) {
                        return $this->redirectToRoute('app_administrateur_index');
                    } else {
                        return $this->redirectToRoute('app_etudiant_dashboard');
                    }
                } else {
                    $this->addFlash('error', 'Email ou mot de passe incorrect.');
                }
            }
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    /**
     * Authenticate user with email and password
     */
    private function authenticateUser(string $email, string $password): ?object
    {
        // Try to find user in both repositories
        $etudiant = $this->entityManager->getRepository(Etudiant::class)->findOneBy(['email' => $email]);
        $admin = $this->entityManager->getRepository(Administrateur::class)->findOneBy(['email' => $email]);
        
        $user = $etudiant ?: $admin;
        
        if ($user && $this->passwordHasher->isPasswordValid($user, $password)) {
            return $user;
        }
        
        return null;
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // This method can be empty - it will be intercepted by the logout key on your firewall
    }

    #[Route('/create-test-users', name: 'app_create_test_users')]
    public function createTestUsers(): Response
    {
        // Create test student
        $etudiant = $this->entityManager->getRepository(Etudiant::class)->findOneBy(['email' => 'test@student.com']);
        if (!$etudiant) {
            $etudiant = new Etudiant();
            $etudiant->setEmail('test@student.com');
            $etudiant->setPassword($this->passwordHasher->hashPassword($etudiant, 'password123'));
            $etudiant->setNom('Student Test');
            $etudiant->setPrenom('Test');
            $etudiant->setClasseActuelle('3A');
            $etudiant->setDepartement('Informatique');
            $etudiant->setOption('Développement Web');
            $etudiant->setMoyenneGenerale(15.5);
            $etudiant->setRoles(['ROLE_USER']);
            
            $this->entityManager->persist($etudiant);
        }

        // Create test admin
        $admin = $this->entityManager->getRepository(Administrateur::class)->findOneBy(['email' => 'admin@test.com']);
        if (!$admin) {
            $admin = new Administrateur();
            $admin->setEmail('admin@test.com');
            $admin->setPassword($this->passwordHasher->hashPassword($admin, 'password123'));
            $admin->setNom('Admin Test');
            $admin->setPrenom('Test');
            $admin->setRoles(['ROLE_ADMIN']);
            
            $this->entityManager->persist($admin);
        }

        $this->entityManager->flush();
        
        $this->addFlash('success', 'Comptes de test créés avec succès !');
        return $this->redirectToRoute('app_login');
    }
}