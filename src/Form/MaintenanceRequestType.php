<?php

namespace App\Form;

use App\Entity\Computer;
use App\Entity\MaintenanceRequest;
use App\Entity\Technician;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaintenanceRequestType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('client', EntityType::class, [
                'class' => \App\Entity\Client::class,
                'choice_label' => 'fullName',
                'label' => 'Client',
                'placeholder' => 'Select a client',
                'required' => true
            ])
            ->add('title', TextType::class, [
                'label' => 'Title',
                'attr' => ['placeholder' => 'Brief description of the issue']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'placeholder' => 'Detailed description of the maintenance request',
                    'rows' => 5
                ]
            ])
            ->add('computer', EntityType::class, [
                'class' => Computer::class,
                'choice_label' => function(Computer $computer) {
                    return $computer->getBrand() . ' ' . $computer->getModel() . ' (' . $computer->getSerialNumber() . ')';
                },
                'label' => 'Computer',
                'placeholder' => 'Select a computer'
            ])
            ->add('priority', ChoiceType::class, [
                'label' => 'Priority',
                'choices' => [
                    'Low' => 'Low',
                    'Medium' => 'Medium',
                    'High' => 'High',
                    'Critical' => 'Critical',
                ]
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Pending' => 'Pending',
                    'In Progress' => 'In Progress',
                    'Completed' => 'Completed',
                    'Cancelled' => 'Cancelled',
                ]
            ])
            ->add('technician', EntityType::class, [
                'class' => Technician::class,
                'choice_label' => function(Technician $technician) {
                    return $technician->getFullName() . ' (' . $technician->getSpecialization() . ')';
                },
                'label' => 'Assigned Technician',
                'placeholder' => 'Select a technician',
                'required' => false
            ])

            ->add('estimatedCost', MoneyType::class, [
                'label' => 'Estimated Cost',
                'currency' => 'USD',
                'required' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MaintenanceRequest::class,
        ]);
    }
}
