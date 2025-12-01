<?php

namespace App\Form;

use App\Entity\AnneeAcademique;
use App\Entity\Configuration;
use App\Entity\TypeQuestionnaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class ConfigurationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'denomination', type: TextType::class, options:[
                'trim' => true,
                'label' => 'Dénomination*',
            ])
            ->add(child: 'sigle', type: TextType::class, options:[
                'trim' => true,
                'label' => 'Sigle*',
            ])
            ->add(child: 'contact', type: TextType::class, options:[
                'trim' => true,
                'label' => 'Contact',
                'required' => false,
            ])
            ->add(child: 'adresse', type: TextType::class, options:[
                'trim' => true,
                'label' => 'Adresse',
                'required' => false,
            ])
            ->add(child: 'anneeCourante', type: EntityType::class, options: [
                'class' => AnneeAcademique::class,                
                'choice_label' => 'libelle',
                'mapped' => false,
                'label' => 'Année courante',
                'required' => false,
                'placeholder' => '--- Année academique ---',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'typeQuestionnaireQCM', type: EntityType::class, options: [
                'class' => TypeQuestionnaire::class,                
                'choice_label' => 'type',
                'mapped' => false,
                'label' => 'Type questionnaire QCM',
                'placeholder' => '--- Type questionnaire ---',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'typeQuestionnaireTEXTE', type: EntityType::class, options: [
                'class' => TypeQuestionnaire::class,                
                'choice_label' => 'type',
                'mapped' => false,
                'label' => 'Type questionnaire TEXTE',
                'placeholder' => '--- Type questionnaire ---',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'typeQuestionnaireFICHIER', type: EntityType::class, options: [
                'class' => TypeQuestionnaire::class,                
                'choice_label' => 'type',
                'mapped' => false,
                'label' => 'Type questionnaire FICHIER',
                'placeholder' => '--- Type questionnaire ---',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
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
            'data_class' => Configuration::class,
        ]);
    }
}
