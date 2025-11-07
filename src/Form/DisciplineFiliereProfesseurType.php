<?php

namespace App\Form;

use App\Entity\DisciplineFiliereProfesseur;
use App\Entity\FiliereAnneeCourante;
use App\Entity\Professeur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class DisciplineFiliereProfesseurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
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
                'constraints' => [
                    new NotBlank, 
                ],
            ])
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => DisciplineFiliereProfesseur::class,
        ]);
    }
}
