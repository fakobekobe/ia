<?php

namespace App\Form;

use App\Entity\Cycle;
use App\Entity\Evaluation;
use App\Entity\Ordre;
use App\Entity\QuestionEvaluation;
use App\Entity\Questionnaire;
use App\Entity\TypeEvaluation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class QuestionEvaluationType extends AbstractType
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
                'constraints' => [
                    new NotBlank,
                ],
            ])        
            ->add(child: 'filiere', type: ChoiceType::class, options: [
                'mapped' => false,
                'label' => false,
                'placeholder' => '--- Filière ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add('classe', ChoiceType::class, [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Classe ---',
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
                'constraints' => [
                    new NotBlank,
                ],
            ])            
            ->add('typeevaluation', EntityType::class, [
                'class' => TypeEvaluation::class,
                'choice_label' => 'type',
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Type évaluation ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add('evaluation', ChoiceType::class, [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Evaluation ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add('questionnaire', ChoiceType::class, [
                'label' => false,
                'mapped' => false,
                'placeholder' => '--- Question ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add('ordre', EntityType::class, [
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
        $resolver->setDefaults([
            'data_class' => QuestionEvaluation::class,
        ]);
    }
}
