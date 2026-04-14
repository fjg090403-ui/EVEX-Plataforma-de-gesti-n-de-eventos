<?php

namespace App\Controller;

use App\Entity\Evento;
use App\Entity\Notificacion;
use App\Entity\Usuario;
use App\Form\EditarPerfilType;
use App\Form\EventoType;
use App\Form\UsuarioGenType;
use App\Form\UsuarioType;
use App\Repository\CategoriaRepository;
use App\Repository\EventoRepository;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Dompdf\Dompdf;
use Dompdf\Options;
use Faker\Provider\Address;
use Knp\Component\Pager\PaginatorInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class ProyectoController extends AbstractController
{

    #[Route('/administracion', name: 'admin_dashboard')]
    public function administracion(EventoRepository $eventoRepository, UsuarioRepository $userRepository): Response
    {
        $totalEventos = $eventoRepository->count([]);
        $totalUsuarios = $userRepository->count([]);
        return $this->render('admin_dashboard.html.twig', [
            'total_eventos' => $totalEventos,
            'total_usuarios' => $totalUsuarios]);
    }

    #[Route('/', name: 'app_categorias')]
    public function index(CategoriaRepository $categoriaRepository): Response
    {
        // Obtenemos todas las categorías
        $categorias = $categoriaRepository->findAll();

        // Renderizamos la vista y enviamos las categorías
        return $this->render('base.html.twig', [
            'categorias' => $categorias,
        ]);
    }

    #[Route('/eventos/{categoria}', name: 'eventos_categoria')]
    public function eventosPorCategoria(string $categoria, EventoRepository $eventoRepository, CategoriaRepository $categoriaRepository): Response
    {
        $eventos = $eventoRepository->findByCategoriaOrdenadosPorFecha($categoria);
        $categoriaElegida = $categoriaRepository->find($categoria);

        return $this->render('eventos.html.twig', [
            'categoria' => $categoriaElegida,
            'eventos' => $eventos,
        ]);
    }

    #[Route('/evento/{id}', name: 'evento_detalle')]
    public function detalleEvento(int $id, EventoRepository $eventoRepository): Response
    {

        $evento = $eventoRepository
            ->find($id);

        if (!$evento) {
            throw $this->createNotFoundException('El evento no existe.');
        }

        return $this->render('evento_detalle.html.twig', [
            'evento' => $evento,
        ]);
    }

    #[Route('/evento/{id}/inscribirse', name: 'evento_inscribirse')]
    public function inscribirse(Evento $evento, EntityManagerInterface $em, MailerInterface $mailer): Response
    {
        $usuario = $this->getUser();

        if (!$usuario) {
            return $this->redirectToRoute('app_login');
        }

        if (!$evento->getUsuarios()->contains($usuario)) {
            $evento->addUsuario($usuario);

            // Obtener propietario del evento
            $propietario = $evento->getPropietario();

            // Solo notificar si no se está inscribiendo a su propio evento
            if ($propietario && $propietario !== $usuario) {
                $notificacion = new Notificacion();
                $notificacion->setContenido(sprintf(
                    'El usuario %s se ha inscrito en tu evento "%s".',
                    $usuario->getUsuario(),
                    $evento->getNombre()
                ));
                $notificacion->setFecha(new \DateTimeImmutable());
                $notificacion->setLeida(false);
                $notificacion->setAdmin($propietario);

                $propietario->addNotificacion($notificacion);
                // No necesitas persistirla manualmente si tienes cascade: ['persist']
            }

            $em->flush();

            // Enviar correo de confirmación
            $email = (new Email())
                ->from('no-reply@evex.com')
                ->to($usuario->getCorreoElectronico())
                ->subject('Confirmación de inscripción en EVEX')
                ->html(sprintf(
                    '<h3>Hola %s,</h3><p>Te has inscrito correctamente en el evento <strong>%s</strong> que se celebrará el %s.</p><p>Gracias por usar EVEX.</p>',
                    htmlspecialchars($usuario->getUsuario()),
                    htmlspecialchars($evento->getNombre()),
                    $evento->getFecha()->format('d/m/Y')
                ));

            $mailer->send($email);

            $this->addFlash('success', 'Te has inscrito correctamente. Se ha enviado un correo de confirmación.');
        } else {
            $this->addFlash('warning', 'Ya estás inscrito en este evento.');
        }

        return $this->redirectToRoute('evento_detalle', ['id' => $evento->getId()]);
    }


    #[Route('/evento/{id}/desinscribirse', name: 'evento_desiscribirse')]
    public function desinscribirse(Evento $evento, EntityManagerInterface $em): Response
    {
        $usuario = $this->getUser();

        if (!$usuario) {
            return $this->redirectToRoute('app_login');
        }

        if ($evento->getUsuarios()->contains($usuario)) {
            $evento->removeUsuario($usuario);
            $em->persist($evento);
            $em->flush();

            $this->addFlash('success', 'Te has desinscrito del evento.');
        }

        return $this->redirectToRoute('evento_detalle', ['id' => $evento->getId()]);
    }
    #[Route('/mis-eventos', name: 'mis_eventos')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function misEventos(EntityManagerInterface $entityManager): Response
    {
        $usuario = $this->getUser(); // Asumiendo que el usuario está autenticado

        // Buscar los eventos donde el usuario está inscrito
        $eventos = $entityManager->getRepository(Evento::class)
            ->createQueryBuilder('e')
            ->innerJoin('e.usuarios', 'u') // Relaciona la entidad Evento con Usuario
            ->where('u.id = :usuario_id')
            ->setParameter('usuario_id', $usuario->getId())
            ->getQuery()
            ->getResult();

        return $this->render('mis_eventos.html.twig', [
            'eventos' => $eventos,
        ]);
    }
    #[Route('/perfil', name: 'perfil_usuario')]
    public function perfil(Request $request, Security $security, PaginatorInterface $paginator): Response
    {
        $user = $security->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $notificacionesPaginadas = null;

        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            $notificacionesPaginadas = $paginator->paginate(
                $user->getNotificaciones(),  // colección de Doctrine
                $request->query->getInt('page', 1),
                5
            );
        }

        return $this->render('perfil.html.twig', [
            'user' => $user,
            'notificaciones' => $notificacionesPaginadas, // puede ser null para no-admins
        ]);
    }

    #[Route('/notificacion/{id}/leida', name: 'marcar_notificacion_leida')]
    public function marcarLeida(Notificacion $notificacion, EntityManagerInterface $em): Response
    {
        $usuario = $this->getUser();

        if ($notificacion->getAdmin() !== $usuario) {
            throw $this->createAccessDeniedException('No puedes marcar esta notificación.');
        }

        // En lugar de solo marcar como leída, la borramos:
        $em->remove($notificacion);
        $em->flush();

        return $this->redirectToRoute('perfil_usuario');
    }

    #[Route('/admin/eventos', name: 'admin_eventos')]
    #[IsGranted('ROLE_ADMIN')]
    public function eventos(EventoRepository $eventoRepository, Security $security): Response
    {
        // Obtener el usuario actualmente autenticado
        $usuario = $security->getUser();

        // Verificar si el usuario tiene el rol SUPERADMIN
        if ($security->isGranted('ROLE_SUPERADMIN')) {
            // Si es SUPERADMIN, obtener todos los eventos
            $events = $eventoRepository->findAll();
        } else {
            // Si no es SUPERADMIN, obtener solo los eventos donde el usuario es propietario
            $events = $eventoRepository->findBy(['propietario' => $usuario]);
        }

        // Lógica para listar o administrar eventos
        return $this->render('admin_eventos.html.twig', [
            'events' => $events
        ]);
    }

    #[Route('/admin/usuarios', name: 'admin_usuarios')]
    #[IsGranted('ROLE_ADMIN')]
    public function usuarios(UsuarioRepository $usuarioRepository): Response
    {
        $usuarios = $usuarioRepository->findAll();

        return $this->render('admin_usuarios.html.twig', [
            'usuarios' => $usuarios
        ]);
    }

    #[Route('/administracion/eventos/{id}/editar', name: 'admin_evento_editar')]
    public function edit(int $id, Request $request): Response
    {
        // Obtener el evento por ID
        $event = $this->getDoctrine()
            ->getRepository(Evento::class)
            ->find($id);

        if (!$event) {
            throw $this->createNotFoundException('Evento no encontrado');
        }

        // Crear el formulario para editar el evento
        $form = $this->createForm(EventoType::class, $event);

        // Procesar el formulario
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Guardar cambios
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->flush();

            // Redirigir a la lista de eventos
            $this->addFlash('success', 'Evento actualizado correctamente');
            return $this->redirectToRoute('admin_eventos');
        }

        return $this->render('evento_editar.html.twig', [
            'form' => $form->createView(),
            'event' => $event
        ]);
    }

    // Ruta para eliminar un evento
    #[Route('/administracion/eventos/{id}/eliminar', name: 'admin_evento_eliminar')]
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        // Obtener el evento por ID
        $event = $this->getDoctrine()
            ->getRepository(Evento::class)
            ->find($id);

        if (!$event) {
            throw $this->createNotFoundException('Evento no encontrado');
        }

        // Eliminar el evento
        $em->remove($event);
        $em->flush();

        // Redirigir a la lista de eventos
        $this->addFlash('success', 'Evento eliminado correctamente');
        return $this->redirectToRoute('admin_eventos');
    }

    #[Route('/admin/eventos/crear', name: 'admin_evento_crear')]
    #[IsGranted('ROLE_ADMIN')]
    public function crearEvento(Request $request, Security $security, EntityManagerInterface $manager): Response
    {
        $evento = new Evento();

        // Establecer al propietario como el usuario autenticado
        $usuario = $security->getUser();
        $evento->setPropietario($usuario);

        // Crear el formulario
        $form = $this->createForm(EventoType::class, $evento);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Persistir el nuevo evento
            $manager->persist($evento);
            $manager->flush();

            // Redirigir a la página de administración de eventos
            return $this->redirectToRoute('admin_eventos');
        }
        $evento = new Evento();
        return $this->render('evento_editar.html.twig', [
            'form' => $form->createView(),
            'event' => $evento
        ]);
    }
    #[Route('/admin/usuarios/crear', name: 'admin_usuarios_crear')]
    #[IsGranted('ROLE_ADMIN')]
    public function crearUsuario(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $usuario = new Usuario();
        $form = $this->createForm(UsuarioType::class, $usuario);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $usuario->setSuperAdmin(false);
            $hashedPassword = $passwordHasher->hashPassword(
                $usuario,
                $usuario->getContrasena()
            );
            $usuario->setContrasena($hashedPassword);
            $entityManager->persist($usuario);
            $entityManager->flush();

            return $this->redirectToRoute('admin_usuarios');
        }

        return $this->render('admin_usuarios_crear.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/admin/usuarios/{id}/editar', name: 'admin_usuarios_editar')]
    #[IsGranted('ROLE_ADMIN')]
    public function editarUsuario(Request $request, Usuario $usuario, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UsuarioGenType::class, $usuario);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('admin_usuarios');
        }

        return $this->render('admin_usuarios_editar.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/admin/evento/asistentes/{id}/pdf', name: 'admin_evento_asistentes_pdf')]
    public function exportarAsistentesPdf(Evento $evento): Response
    {
        $usuarios = $evento->getUsuarios();

        // Renderizamos una vista HTML con los datos
        $html = $this->renderView('asistentes_pdf.html.twig', [
            'evento' => $evento,
            'usuarios' => $usuarios,
        ]);

        $options = new Options();
        $options->set('defaultFont', 'Poppins');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="asistentes_evento.pdf"',
        ]);
    }

    #[Route('/perfil/editar', name: 'perfil_editar')]
    public function editarPerfil(
        Security $security,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $user = $security->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(EditarPerfilType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Perfil actualizado correctamente.');

            return $this->redirectToRoute('perfil_usuario');
        }

        return $this->render('perfil/editar.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}