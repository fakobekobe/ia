<?php

namespace App\Form;

use App\Entity\Affectation;
use App\Entity\Cours;
use App\Entity\CoursClasse;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class CoursClasseType extends AbstractType
{
    public function __construct(
        private TokenStorageInterface $security,
    ){}
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'cours', type: EntityType::class, options: [
                'class' => Cours::class,
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('c')
                        ->where('c.professeur = :id')
                        ->setParameter('id', $this->security->getToken()->getUser()->getId())
                        ->orderBy('c.titre', 'ASC');
                },
                'choice_label' => 'titre',
                'label' => false,
                'placeholder' => '--- Cours ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => CoursClasse::class,
        ]);
    }
}
