<?php

// src/Form/EventType.php
namespace App\Form;

use App\Entity\Categoria;
use App\Entity\Evento;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;

class EventoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'Nombre del Evento'
            ])
            ->add('fecha', DateType::class, [
                'label' => 'Fecha',
                'widget' => 'single_text'
            ])
            ->add('descripcion', TextType::class, [
                'label' => 'Descripcion'
            ])
            ->add('ciudad', TextType::class, [
                'label' => 'Ciudad'
            ])
            ->add('localidad', TextType::class, [
                'label' => 'Localidad'
            ])
            ->add('introduccion', TextType::class, [
                'label' => 'Introduccion'
            ])
            ->add('categoria', EntityType::class, [
                'class' => Categoria::class, // Especifica la clase de la entidad
                'choice_label' => 'nombre', // Asegúrate de que 'nombre' es el campo que quieres mostrar
                'label' => 'Categoría',
                'placeholder' => 'Selecciona una categoría', // Un valor placeholder en caso de que quieras que el campo no sea obligatorio inicialmente
                'required' => true, // Puedes decidir si es obligatorio o no
            ])
            ->add('aforo', NumberType::class, [
                'label' => 'Aforo'
            ]);

    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Evento::class,
        ]);
    }
}
