<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Contrat;
use App\Enum\TypeContratEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContratType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('typeContrat', EnumType::class, [
                'label' => 'Type de contrat',
                'class' => TypeContratEnum::class,
                'attr'  => ['class' => 'form-control'],
            ])
            ->add('dateDebut', DateType::class, [
                'label'  => 'Date de début',
                'widget' => 'single_text',
                'attr'   => ['class' => 'form-control'],
            ])
            ->add('dateFin', DateType::class, [
                'label'      => 'Date de fin',
                'widget'     => 'single_text',
                'required'   => false,
                'empty_data' => null,
                'attr'       => ['class' => 'form-control'],
            ])
            ->add('salaireBase', NumberType::class, [
                'label' => 'Salaire de base (FCFA)',
                'scale' => 2,
                'attr'  => ['class' => 'form-control', 'placeholder' => 'ex : 500000'],
            ])
            ->add('periodeEssai', CheckboxType::class, [
                'label'    => "Période d'essai",
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Contrat::class]);
    }
}
