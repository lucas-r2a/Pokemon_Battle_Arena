<?php

namespace App\Form;

use App\Entity\PokemonTeam;
use App\Entity\Teams;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AddPokemonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pokemon_api_id')
            ->add('nickname')
            ->add('level')
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('equipe', EntityType::class, [
                'class' => Teams::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PokemonTeam::class,
        ]);
    }
}
