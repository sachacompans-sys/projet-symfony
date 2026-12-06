<?php

namespace App\Form;

use App\Entity\Backlog;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BacklogType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'À jouer' => 'a_jouer',
                    'Terminé' => 'termine',
                ],
                'attr' => [
                    'class' => 'mt-1 block w-full rounded-lg bg-gray-900 border border-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none',
                ],
            ])
            ->add('objectif', TextType::class, [
                'label' => 'Objectif perso (optionnel)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: Finir l\'histoire, 100% succès, Coop...',
                    'class' => 'mt-1 block w-full rounded-lg bg-gray-900 border border-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Backlog::class,
        ]);
    }
}
