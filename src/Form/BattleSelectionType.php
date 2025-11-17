<?php

namespace App\Form;

use App\Entity\Teams;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BattleSelectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('player1', EntityType::class, [
                'class' => Teams::class,
                'choice_label' => 'name',
                'label' => 'Votre équipe',
            ])
            ->add('player2', EntityType::class, [
                'class' => Teams::class,
                'choice_label' => 'name',
                'label' => 'Équipe adverse',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
