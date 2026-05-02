<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Departement;
use App\Entity\Employe;
use App\Entity\Poste;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matricule', TextType::class, [
                'label' => 'Matricule',
                'attr'  => ['placeholder' => 'ex : EMP001', 'class' => 'form-control'],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'attr'  => ['class' => 'form-control'],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'attr'  => ['class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'attr'  => ['class' => 'form-control'],
            ])
            ->add('dateNaissance', DateType::class, [
                'label'  => 'Date de naissance',
                'widget' => 'single_text',
                'attr'   => ['class' => 'form-control'],
            ])
            ->add('genre', ChoiceType::class, [
                'label'   => 'Genre',
                'choices' => ['Masculin' => 'M', 'Féminin' => 'F'],
                'attr'    => ['class' => 'form-control'],
            ])
            ->add('departement', EntityType::class, [
                'label'        => 'Département',
                'class'        => Departement::class,
                'choice_label' => 'nom',
                'placeholder'  => '-- Sélectionner un département --',
                'attr'         => ['class' => 'form-control'],
            ])
            ->add('poste', EntityType::class, [
                'label'        => 'Poste',
                'class'        => Poste::class,
                'choice_label' => 'intitule',
                'placeholder'  => '-- Sélectionner un poste --',
                'attr'         => ['class' => 'form-control'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Employe::class]);
    }
}
