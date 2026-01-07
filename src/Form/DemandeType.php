<?php

namespace App\Form;

use App\Entity\Demande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'mapped' => false,
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'mapped' => false,
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'mapped' => false,
            ])

            ->add('prestation', ChoiceType::class, [
                'label' => 'Type de rendez-vous',
                'choices' => [
                    'Consultation' => 'CONSULTATION',
                    'Analyse' => 'ANALYSE',
                    'Échographie' => 'ECHOGRAPHIE',
                    'Analyse + Échographie' => 'ANALYSE_ECHOGRAPHIE',
                ],
            ])

            ->add('specialite', ChoiceType::class, [
                'label' => 'Spécialité du rendez-vous',
                'choices' => [
                    'Généraliste' => 'GENERALISTE',
                    'Ophtalmologue' => 'OPHTALMOLOGUE',
                    'Cardiologue' => 'CARDIOLOGUE',
                ],
            ])

            ->add('enregistrer', SubmitType::class, [
                'label' => 'Enregistrer',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Demande::class,
        ]);
    }
}
