<?php

namespace App\Form;

use App\Entity\Affectation;
use App\Entity\Classe;
use App\Entity\Professeur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class AffectationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'professeur', type: EntityType::class, options: [
                'class' => Professeur::class,
                'choice_label' => function (Professeur $professeur) : string
                {
                    return $professeur->getNomComplet() ;
                },
                'label' => false,
                'placeholder' => '--- Professeur ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'classe', type: EntityType::class, options: [
                'class' => Classe::class,
                'choice_label' => function (Classe $classe) : string
                {
                    return $classe->getDescription() ;
                },
                'label' => false,
                'placeholder' => '--- Classe ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Affectation::class,
        ]);
    }
}
