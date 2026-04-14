<?php


namespace App\Form;

use App\Entity\Usuario;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\Extension\Core\Type\{TextType, EmailType, PasswordType, DateType, SubmitType};
use Symfony\Component\OptionsResolver\OptionsResolver;

class UsuarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('usuario', TextType::class, [
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'El campo de usuario no puede estar vacío.'
                    ]),
                ],
            ])
            ->add('correoElectronico', EmailType::class, [
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'El correo electrónico no puede estar vacío.'
                    ]),
                    new Assert\Email([
                        'message' => 'El correo electrónico no es válido.'
                    ]),
                ],
            ])
            ->add('contrasena', PasswordType::class, [
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'La contraseña no puede estar vacía.'
                    ]),
                ],
            ])
            ->add('fechaNacimiento', DateType::class, [
                'widget' => 'choice',
                'years' => range(1900, date('Y')),
                'placeholder' => [
                    'day' => 'Día', 'month' => 'Mes', 'year' => 'Año'
                ],
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'La fecha de nacimiento es obligatoria.'
                    ])
                ]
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
            ])
            ->add('Guardar', SubmitType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
        ]);
    }
}
