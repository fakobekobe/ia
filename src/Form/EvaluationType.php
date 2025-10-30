<?php

namespace App\Form;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use App\Entity\Cycle;
use App\Entity\DisciplineFiliere;
use App\Entity\Evaluation;
use App\Entity\FiliereAnneeCourante;
use App\Entity\PeriodeAcademique;
use App\Entity\TypeEvaluation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class EvaluationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder  
            ->add(child: 'cycle', type: EntityType::class, options: [
                'class' => Cycle::class,
                'mapped' => false,
                'choice_label' => function (Cycle $cycle) : string
                {
                    return $cycle->getLibelle();
                },
                'label' => false,
                'placeholder' => '--- Cycle ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'periode', type: ChoiceType::class, options: [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Période ---',
                'attr' => [
                    'class' => 'form-control'
                ],
            ])
        
            ->add(child: 'filiere', type: EntityType::class, options: [
                'class' => FiliereAnneeCourante::class,
                'mapped' => false,
                'choice_label' => function (FiliereAnneeCourante $filiere) : string
                {
                    return $filiere->getDescription();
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
            ->add(child: 'discipline', type: ChoiceType::class, options: [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Discipline ---',
                'attr' => [
                    'class' => 'form-control'
                ],
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => function (Classe $classe) : string
                {
                    return $classe->getDescription();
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
            ->add('typeevaluation', EntityType::class, [
                'class' => TypeEvaluation::class,
                'choice_label' => 'type',
                'label' => false,
                'placeholder' => '--- Type évaluation ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add('anneeacademqiue', EntityType::class, [
                'class' => AnneeAcademique::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Année academique ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'date', type:DateTimeType::class, options: [

            ])
            ->add(child: 'duree', type: IntegerType::class, options: [

            ])
            ->add(child: 'bareme', type: IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evaluation::class,
        ]);
    }
}
