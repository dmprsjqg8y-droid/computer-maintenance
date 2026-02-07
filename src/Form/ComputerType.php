<?php

namespace App\Form;

use App\Entity\Computer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ComputerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('serialNumber', TextType::class, [
                'label' => 'Serial Number',
                'attr' => ['placeholder' => 'e.g., SN123456789']
            ])
            ->add('brand', TextType::class, [
                'label' => 'Brand',
                'attr' => ['placeholder' => 'e.g., Dell, HP, Lenovo']
            ])
            ->add('model', TextType::class, [
                'label' => 'Model',
                'attr' => ['placeholder' => 'e.g., Latitude 5520']
            ])
            ->add('processor', TextType::class, [
                'required' => false,
                'label' => 'Processor',
                'attr' => ['placeholder' => 'e.g., Intel Core i7']
            ])
            ->add('ram', TextType::class, [
                'required' => false,
                'label' => 'RAM',
                'attr' => ['placeholder' => 'e.g., 16GB']
            ])
            ->add('storage', TextType::class, [
                'required' => false,
                'label' => 'Storage',
                'attr' => ['placeholder' => 'e.g., 512GB SSD']
            ])
            ->add('purchaseDate', DateType::class, [
                'required' => false,
                'widget' => 'single_text',
                'label' => 'Purchase Date'
            ])
            ->add('location', TextType::class, [
                'required' => false,
                'label' => 'Location',
                'attr' => ['placeholder' => 'e.g., Office 101, IT Department']
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Active' => 'Active',
                    'Under Maintenance' => 'Under Maintenance',
                    'Retired' => 'Retired',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Computer::class,
        ]);
    }
}
