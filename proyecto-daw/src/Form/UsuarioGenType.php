<?php
// src/Form/UsuarioType.php
      namespace App\Form;

      use App\Entity\Usuario;
      use Symfony\Component\Form\AbstractType;
      use Symfony\Component\Form\FormBuilderInterface;
      use Symfony\Component\OptionsResolver\OptionsResolver;
      use Symfony\Component\Form\Extension\Core\Type\TextType;
      use Symfony\Component\Form\Extension\Core\Type\EmailType;
      use Symfony\Component\Form\Extension\Core\Type\PasswordType;
      use Symfony\Component\Form\Extension\Core\Type\DateType;
      use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

      class UsuarioGenType extends AbstractType
      {
          public function buildForm(FormBuilderInterface $builder, array $options)
          {
              $builder
                  ->add('usuario', TextType::class)
                  ->add('correoElectronico', EmailType::class)
                  ->add('fechaNacimiento', DateType::class, [
                      'widget' => 'single_text',
                  ])
                  ->add('dni', TextType::class)
                  ->add('administrador', CheckboxType::class, [
                      'required' => false,
                  ])
                  ->add('superAdmin', CheckboxType::class, [
                      'required' => false,
                  ]);
          }

          public function configureOptions(OptionsResolver $resolver)
          {
              $resolver->setDefaults([
                  'data_class' => Usuario::class,
              ]);
          }
      }
