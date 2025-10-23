<?php

namespace App\Form;

use App\Entity\Civilite;
use App\Entity\Genre;
use App\Entity\Professeur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProfesseurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'matricule', type: TextType::class, options: [
                'trim' => true,
                'label' => false,
                'attr' => [
                    'placeholder' => 'Matricule',
                    'autocomplete' => 'off',
                    'autofocus' => true,
                ],
                'constraints' => [
                    new NotBlank
                ],
            ])
            ->add(child: 'nom', type: TextType::class, options: [
                'trim' => true,
                'label' => false,
                'attr' => [
                    'placeholder' => 'Nom',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank
                ],
            ])
            ->add(child: 'prenoms', type: TextType::class, options: [
                'trim' => true,
                'label' => false,
                'attr' => [
                    'placeholder' => 'Prénoms',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank
                ],
            ])
            ->add(child: 'email', type: TextType::class, options: [
                'trim' => true,
                'label' => false,
                'attr' => [
                    'placeholder' => 'Email',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank, 
                    new Email
                ],
            ])
            ->add(child: 'contact', type: textType::class, options: [
                'trim' => true,
                'label' => false,
                'required' => false,
                'attr' => [
                    'placeholder' => 'Contact',
                    'autocomplete' => 'off',
                ],
            ])
            ->add(child: 'genre', type: EntityType::class, options: [
                'class' => Genre::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Genre ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'civilite', type: EntityType::class, options: [
                'class' => Civilite::class,
                'choice_label' => 'libelle',
                'label' => false,
                'placeholder' => '--- Civilité ---',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank,
                ],
            ])
            ->add(child: 'plainPassword', type: RepeatedType::class, options: [
                'type' => PasswordType::class,
                'mapped' => false,
                'label' => false,
                'options' => [
                    'attr' => [
                        'autocomplete' => 'new-password',
                    ],
                ],
                'first_options' => [
                    'constraints' => [
                        new NotBlank(options: [
                            'message' => 'Veuillez entrer un mot de passe',
                        ]),
                        new Length(exactly: [
                            'min' => 6,
                            'minMessage' => 'Votre mot de passe doit faire au minimum {{ limit }} charactères',
                            // max length allowed by Symfony for security reasons
                            'max' => 4096,
                        ]),
                    ],
                    'label' => false,
                    'attr' => [
                        'placeholder' => 'Mot de passe',
                    ],
                ],
                'second_options' => [
                    'label' => false,
                    'attr' => [
                        'placeholder' => 'Confirmez mot de passe',
                    ],
                ],
                'invalid_message' => 'Le mot de passe est différent',
            ])
            ->add(child: 'actif', type: CheckboxType::class, options: [
                'label' => "Est actif",
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'data_class' => Professeur::class,
        ]);
    }
}
