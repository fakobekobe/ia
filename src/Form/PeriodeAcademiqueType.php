<?php

namespace App\Form;

use App\Entity\Cycle;
use App\Entity\Periode;
use App\Entity\PeriodeAcademique;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class PeriodeAcademiqueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'cycle', type: EntityType::class, options: [
                'class' => Cycle::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Cycle ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'periode', type: EntityType::class, options: [
                'class' => Periode::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Période ---',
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
            'data_class' => PeriodeAcademique::class,
        ]);
    }
}
