<?php

namespace App\Form;

use App\Entity\Affectation;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class CorrectionType extends AbstractType
{
    public function __construct(
        private TokenStorageInterface $security,
    ){}
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('classe', EntityType::class, [
                'class' => Affectation::class,
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('a')
                        ->leftJoin('a.classe', 'c')
                        ->leftJoin('a.professeur', 'p')
                         ->where('p.id = :id')
                        ->setParameter('id', $this->security->getToken()->getUser()->getId())
                        ->orderBy('c.id', 'ASC')                        
                        ;
                },
                'choice_label' => function (Affectation $affectation): string {
                    return $affectation->getClasse()->getDescription();
                },
                'choice_value' => function (?Affectation $affectation): string {
                    return $affectation ? $affectation->getClasse()->getId() : '';
                },
                'label' => false,
                'placeholder' => '--- Classe ---',
                'attr' => [
                    'class' => 'form-control',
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
            ->add(child: 'evaluation', type: ChoiceType::class, options: [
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
