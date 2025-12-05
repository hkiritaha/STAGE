<?php

namespace App\Form;

use App\Entity\Etudiant;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Range;

class EtudiantRegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer votre email']),
                    new Email(['message' => 'Veuillez entrer un email valide']),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'exemple@email.com'
                ]
            ])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => [
                    'label' => 'Mot de passe',
                    'constraints' => [
                        new NotBlank(['message' => 'Veuillez entrer un mot de passe']),
                        new Length([
                            'min' => 6,
                            'minMessage' => 'Votre mot de passe doit contenir au moins {{ limit }} caractères',
                        ]),
                    ],
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Mot de passe'
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'class' => 'form-control',
                        'placeholder' => 'Confirmer le mot de passe'
                    ]
                ],
                'invalid_message' => 'Les mots de passe doivent être identiques',
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer votre nom']),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Votre nom'
                ]
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer votre prénom']),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Votre prénom'
                ]
            ])
            ->add('classeActuelle', ChoiceType::class, [
                'label' => 'Classe actuelle',
                'choices' => [
                    '1A' => '1A',
                    '2A' => '2A',
                    '3A' => '3A',
                    '4A' => '4A',
                    '5A' => '5A',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner votre classe']),
                ],
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('departement', ChoiceType::class, [
                'label' => 'Département',
                'choices' => [
                    'Informatique' => 'Informatique',
                    'Électrique' => 'Électrique',
                    'Mécanique' => 'Mécanique',
                    'Civil' => 'Civil',
                    'Chimie' => 'Chimie',
                    'Autre' => 'Autre',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner votre département']),
                ],
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('option', TextType::class, [
                'label' => 'Option/Spécialisation',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Développement Web, IA, etc.'
                ]
            ])
            ->add('moyenneGenerale', NumberType::class, [
                'label' => 'Moyenne générale',
                'required' => false,
                'constraints' => [
                    new Range([
                        'min' => 0,
                        'max' => 20,
                        'notInRangeMessage' => 'La moyenne doit être comprise entre {{ min }} et {{ max }}',
                    ]),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '15.5',
                    'step' => '0.1',
                    'min' => '0',
                    'max' => '20'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etudiant::class,
        ]);
    }
}
