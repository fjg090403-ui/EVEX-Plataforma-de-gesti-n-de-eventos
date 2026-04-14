<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;

class CambiarPasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('oldPassword', PasswordType::class, [
                'label' => 'Contraseña actual',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Por favor, introduce tu contraseña actual',
                    ]),
                ],
                'mapped' => false,
            ])
            ->add('newPassword', PasswordType::class, [
                'label' => 'Nueva contraseña',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Por favor, introduce una nueva contraseña',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'La nueva contraseña debe tener al menos {{ limit }} caracteres',
                    ]),
                ],
                'mapped' => false,
            ]);
    }
}