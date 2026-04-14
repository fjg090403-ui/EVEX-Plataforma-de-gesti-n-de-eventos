<?php

// src/Form/EditarPerfilType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Entity\Usuario;
use Symfony\Component\Validator\Constraints as Assert;

class EditarPerfilType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('usuario', TextType::class, [
                'label' => 'Nombre de usuario',
            ])
            ->add('correoElectronico', EmailType::class, [
                'label' => 'Correo electrónico',
            ])
            ->add('fechaNacimiento', DateType::class, [
                'label' => 'Fecha de nacimiento',
                'widget' => 'single_text',
                'html5' => true,
                'format' => 'yyyy-MM-dd',
            ])
            ->add('dni', TextType::class, [
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'El DNI no puede estar vacío.'
                    ]),
                    new Assert\Regex([
                        'pattern' => '/^[0-9]{8}[A-Za-z]$/',
                        'message' => 'El DNI no es válido. Ejemplo: 12345678Z'
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
        ]);
    }
}
