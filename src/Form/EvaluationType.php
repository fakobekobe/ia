<?php

namespace App\Form;

use App\Entity\Cycle;
use App\Entity\Evaluation;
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
            ->add(child: 'filiere', type: ChoiceType::class, options: [
                'mapped' => false,
                'label' => false,
                'placeholder' => '--- Filière ---',
                'attr' => [
                    'class' => 'form-control'
                ],
            ])
            ->add('classe', ChoiceType::class, [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Classe ---',
                'attr' => [
                    'class' => 'form-control'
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
            ->add(child: 'duree', type: IntegerType::class, options: [
                'label' => 'Durée en minute',
                'required' => false,
                'attr' => [
                    'min' => 1
                ],
            ])
            ->add(child: 'bareme', type: IntegerType::class, options: [
                'label' => 'Barème',
                'attr' => [
                    'min' => 1
                ],
            ],)
            ->add(child: 'date', type:DateTimeType::class, options: [
                'label' => 'Date de début',
            ] )
            ->add(child: 'dateFin', type:DateTimeType::class, options: [
                'label' => 'Date de fin',
            ] )
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evaluation::class,
        ]);
    }
}
