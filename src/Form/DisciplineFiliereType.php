<?php

namespace App\Form;

use App\Entity\Discipline;
use App\Entity\DisciplineFiliere;
use App\Entity\FiliereAnneeCourante;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class DisciplineFiliereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'filiere', type: EntityType::class, options: [
                'class' => FiliereAnneeCourante::class,
                'choice_label' => function (FiliereAnneeCourante $filiere) : string
                {
                    return $filiere->getFiliere()->getCycle()->getLibelle() . ' en ' .
                    $filiere->getFiliere()->getNiveau()->getLibelle() . ' option ' .
                    $filiere->getFiliere()->getOptions()->getLibelle() . ' ' .
                    $filiere->getAnneecourante()->getLibelle() ;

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
            ->add(child: 'discipline', type: EntityType::class, options: [
                'class' => Discipline::class,
                'choice_label' => 'nom',
                'label' => false,
                'placeholder' => '--- Discipline ---',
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
            'data_class' => DisciplineFiliere::class,
        ]);
    }
}
