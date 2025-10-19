<?php

namespace App\Form;

use App\Entity\AnneeCourante;
use App\Entity\Filiere;
use App\Entity\FiliereAnneeCourante;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class FiliereAnneeCouranteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('filiere', EntityType::class, [
                'class' => Filiere::class,
                'choice_label' => function (Filiere $filiere) : string
                {
                    return $filiere->getCycle()->getLibelle() . ' en ' .
                    $filiere->getNiveau()->getLibelle() . ' option ' .
                    $filiere->getOptions()->getLibelle() ;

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
            ->add(child: 'anneecourante', type: EntityType::class, options: [
                'class' => AnneeCourante::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Année courante ---',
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
            'data_class' => FiliereAnneeCourante::class,
        ]);
    }
}
