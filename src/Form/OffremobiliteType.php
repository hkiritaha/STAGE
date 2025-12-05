<?php

namespace App\Form;

use App\Entity\Offremobilite;
use App\Entity\Universitepartenaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OffremobiliteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('description')
            ->add('date_limite', null, [
                'widget' => 'single_text'
            ])
            ->add('lien_formulaire')
            ->add('universite_partenaire', EntityType::class, [
                'class' => Universitepartenaire::class,
                'choice_label' => 'nom',
                'placeholder' => 'Select a university partner',
                'required' => true
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Offremobilite::class,
        ]);
    }
}
