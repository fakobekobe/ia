<?php

namespace App\Form;

use App\Entity\Cycle;
use App\Entity\Filiere;
use App\Entity\Niveau;
use App\Entity\Options;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class FiliereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'cycle', type: EntityType::class, options: [
                'class' => Cycle::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => 'Cycle',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add(child: 'niveau', type: EntityType::class, options: [
                'class' => Niveau::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => 'Niveau',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'options', type: EntityType::class, options: [
                'class' => Options::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => 'Option',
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
            'data_class' => Filiere::class,
        ]);
    }
}
