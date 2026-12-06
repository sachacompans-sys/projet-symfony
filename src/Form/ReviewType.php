<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating', ChoiceType::class, [
                'label' => 'Note (sur 5)',
                'choices' => [
                    '1 - Très mauvais' => 1,
                    '2 - Décevant' => 2,
                    '3 - Correct' => 3,
                    '4 - Très bon' => 4,
                    '5 - Chef-d\'œuvre' => 5,
                ],
                'attr' => [
                    'class' => 'mt-1 block w-full rounded-lg bg-gray-900 border border-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none',
                ],
            ])
            ->add('commentaire', TextareaType::class, [
                'label' => 'Votre avis',
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Partagez votre expérience sur ce jeu...',
                    'class' => 'mt-1 block w-full rounded-lg bg-gray-900 border border-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
