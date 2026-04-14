<?php

namespace App\Controller;
use App\Form\CambiarPasswordType;
use App\Form\UsuarioGenType;
use App\Entity\Usuario;
use App\Form\UsuarioType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/entrar', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils, Security $security): Response
    {

        if ($security->getUser()) {
            return $this->redirectToRoute('app_categorias');
        }

        // obtener el último mensaje de error de autenticación, si existe
        $error = $authenticationUtils->getLastAuthenticationError();
        // último nombre de usuario introducido
        $lastUsername = $authenticationUtils->getLastUsername();
        if ($error instanceof AuthenticationException) {
            $error = new AuthenticationException('Error de autenticacion');
        }
        return $this->render('login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }


    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Esto no debería ejecutarse nunca.');
    }

    #[Route('/registro', name: 'app_registro')]
    public function registro(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, Security $security): Response
    {

        if ($security->getUser()) {
            return $this->redirectToRoute('app_categorias'); // o donde quieras redirigir
        }

        $usuario = new Usuario();
        $form = $this->createForm(UsuarioType::class, $usuario);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $usuario->setSuperAdmin(false);
            $usuario->setContrasena(
                $hasher->hashPassword($usuario, $usuario->getContrasena())
            );
            $usuario->setAdministrador(false);
            $em->persist($usuario);
            $em->flush();

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registro.html.twig', [
            'formulario' => $form->createView(),
        ]);
    }

    #[Route('/perfil/cambiar-password', name: 'perfil_cambiar_password')]
    public function cambiarPassword(
        Security $security,
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $security->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(CambiarPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $oldPassword = $form->get('oldPassword')->getData();
            $newPassword = $form->get('newPassword')->getData();

            if ($passwordHasher->isPasswordValid($user, $oldPassword)) {
                $user->setPassword(
                    $passwordHasher->hashPassword($user, $newPassword)
                );
                $entityManager->flush();

                $this->addFlash('success', 'Contraseña cambiada correctamente.');

                return $this->redirectToRoute('perfil_usuario');
            } else {
                $this->addFlash('danger', 'La contraseña actual es incorrecta.');
            }
        }

        return $this->render('perfil/cambiar_password.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
