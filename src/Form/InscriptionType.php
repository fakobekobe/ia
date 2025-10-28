<?php

namespace App\Form;

use App\Entity\AnneeAcademique;
use App\Entity\Classe;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class InscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add(child: 'anneeacademique', type: EntityType::class, options: [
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
            ->add(child: 'classe', type: EntityType::class, options: [
                'class' => Classe::class,
                'choice_label' => function (Classe $classe) : string
                {
                    return $classe->getDescription() ;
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
            ->add('envoyer', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
