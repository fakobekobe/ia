<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\FiliereAnneeCourante;
use App\Entity\Ordre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class ClasseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'filiere', type: EntityType::class, options: [
                'class' => FiliereAnneeCourante::class,
                'choice_label' => function (FiliereAnneeCourante $filiere) : string
                {
                    return $filiere->getDescription() ;
                },
                'label' => false,
                'placeholder' => '--- Filière ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'ordre', type: EntityType::class, options: [
                'class' => Ordre::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Ordre ---',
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
            'data_class' => Classe::class,
        ]);
    }
}
