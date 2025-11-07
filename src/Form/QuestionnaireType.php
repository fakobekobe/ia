<?php

namespace App\Form;

use App\Entity\Professeur;
use App\Entity\Questionnaire;
use App\Entity\TypeQuestionnaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class QuestionnaireType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'professeur', type: EntityType::class, options: [
                'class' => Professeur::class,
                'choice_label' => function (Professeur $prof) : string
                {
                    return $prof->getNomComplet();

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
            ->add('typequestionnaire', EntityType::class, [
                'class' => TypeQuestionnaire::class,
                'choice_label' => 'type',
                'label' => false,
                'placeholder' => '--- Type de questionnaire ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'question', type: TextareaType::class, options: [
                'label' => false,
                'trim' => true,
                'attr' => [
                    'autocomplete' => false,
                    'placeholder' => 'Votre question'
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
            'data_class' => Questionnaire::class,
        ]);
    }
}
