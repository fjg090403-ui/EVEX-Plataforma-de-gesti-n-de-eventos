<?php

namespace App\DataFixtures;

use App\Entity\Usuario;
use App\Entity\Categoria;
use App\Entity\Evento;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $usuarioPropietario = $manager->getRepository(Usuario::class)->find(1);
        $faker = Factory::create('es_ES');

        // Ciudades y barrios reales de Andalucía
        $ciudadesAndalucia = [
            'Sevilla' => ['Triana', 'Macarena', 'Nervión', 'Los Remedios'],
            'Granada' => ['Albaicín', 'Realejo', 'Zaidín', 'Centro'],
            'Córdoba' => ['Centro', 'Figueroa', 'Brillante', 'Poniente'],
            'Málaga' => ['Centro Histórico', 'Teatinos', 'El Palo', 'La Malagueta'],
            'Jaén' => ['Bailén', 'La Magdalena', 'Las Fuentezuelas', 'El Valle'],
            'Cádiz' => ['La Viña', 'El Mentidero', 'Santa María', 'La Laguna'],
            'Huelva' => ['La Orden', 'El Torrejón', 'Isla Chica', 'La Merced'],
            'Almería' => ['La Cañada', 'El Alquián', 'El Zapillo', 'Centro'],
        ];

        // Crear categorías
        $categoriaNombres = [
            'Ciencia' => 'Eventos relacionados con la investigación y la divulgación científica.',
            'Arte' => 'Eventos que promueven la expresión artística en diversas formas.',
            'Deporte' => 'Eventos deportivos que fomentan la actividad física y la competencia.',
            'Entretenimiento' => 'Eventos diseñados para el disfrute y la diversión del público.',
            'Naturaleza' => 'Eventos que promueven la conexión con el medio ambiente.',
            'Musical' => 'Eventos musicales de diferentes géneros y estilos.',
        ];

        $categorias = [];

        foreach ($categoriaNombres as $nombre => $descripcion) {
            $categoria = new Categoria();
            $categoria->setNombre($nombre);
            $categoria->setDescripcion($descripcion);
            $manager->persist($categoria);
            $categorias[$nombre] = $categoria;
        }

        $manager->flush();

        // Crear usuarios
        $usuarios = [];

        for ($i = 0; $i < 10; $i++) {
            $usuario = new Usuario();
            $usuario->setUsuario($faker->userName);
            $usuario->setCorreoElectronico($faker->email);

            $plainPassword = 'password123';
            $hashedPassword = $this->passwordHasher->hashPassword($usuario, $plainPassword);
            $usuario->setContrasena($hashedPassword);
            $usuario->setSuperAdmin(false);

            $usuario->setFechaNacimiento($faker->dateTimeBetween('-30 years', '-18 years'));
            $usuario->setDni($faker->numerify('########A'));
            $usuario->setAdministrador($faker->boolean(10));
            $manager->persist($usuario);
            $usuarios[] = $usuario;
        }

        $manager->flush();

        // Descripciones realistas por categoría
        $descripcionesPorCategoria = [
            'Ciencia' => 'Una jornada para descubrir los últimos avances en ciencia, tecnología e innovación en Andalucía.',
            'Arte' => 'Una muestra de arte contemporáneo andaluz con exposiciones, charlas y talleres en vivo.',
            'Deporte' => 'Competición regional con atletas de toda Andalucía en distintas disciplinas.',
            'Entretenimiento' => 'Evento familiar con actividades, espectáculos y juegos para todas las edades.',
            'Naturaleza' => 'Excursiones guiadas y talleres de educación ambiental en espacios naturales protegidos.',
            'Musical' => 'Festival con actuaciones en directo de artistas andaluces y nacionales.',
        ];

        // Nombres de eventos (pueden ser adaptados a cada categoría)
        $temasEventos = [
            'Ciencia' => [
                'Semana de la Ciencia de Andalucía',
                'Encuentro sobre Energías Renovables',
                'Feria de la Tecnología Educativa',
                'Charlas de Divulgación Científica',
                'Jornadas sobre Cambio Climático'
            ],
            'Arte' => [
                'Noche en Blanco de Sevilla',
                'Bienal de Arte Contemporáneo',
                'Ruta de los Patios de Córdoba',
                'Exposición de Escultura Urbana',
                'Muestra de Cine Andaluz'
            ],
            'Deporte' => [
                'Maratón de Málaga',
                'Campeonato Andaluz de Natación',
                'Torneo de Fútbol Juvenil en Granada',
                'Ruta Cicloturista Sierra Nevada',
                'Competición de Escalada en Roca'
            ],
            'Entretenimiento' => [
                'Festival del Humor de Cádiz',
                'Feria del Videojuego de Sevilla',
                'Noche de Magia en Almería',
                'Jornadas de Cultura Pop en Huelva',
                'Cine de Verano en la Playa'
            ],
            'Naturaleza' => [
                'Senderismo por el Parque de Doñana',
                'Ruta Botánica por Sierra de Grazalema',
                'Limpieza de Playas en la Costa del Sol',
                'Observación de Aves en Marismas del Odiel',
                'Taller de Permacultura en Alpujarras'
            ],
            'Musical' => [
                'Festival Flamenco de Jerez',
                'Conciertos al Aire Libre en Córdoba',
                'Jazz en la Costa en Almuñécar',
                'Noche de Rock Andaluz',
                'Orquesta Sinfónica al Atardecer'
            ]
        ];

        foreach ($temasEventos as $categoriaNombre => $nombresEventos) {
            foreach ($nombresEventos as $nombreEvento) {
                $evento = new Evento();
                $evento->setNombre($nombreEvento);
                $evento->setIntroduccion($faker->sentence());
                $evento->setDescripcion($descripcionesPorCategoria[$categoriaNombre]);
                $evento->setAforo($faker->numberBetween(50, 500));
                $evento->setFecha($faker->dateTimeBetween('now', '+1 year'));

                // Ciudad y localidad reales de Andalucía
                $ciudad = array_rand($ciudadesAndalucia);
                $localidad = $faker->randomElement($ciudadesAndalucia[$ciudad]);
                $evento->setCiudad($ciudad);
                $evento->setLocalidad($localidad);

                $evento->setCategoria($categorias[$categoriaNombre]);
                $evento->addUsuario($usuarios[array_rand($usuarios)]);

                $evento->setPropietario($usuarios[array_rand($usuarios)]);
                $manager->persist($evento);
            }
        }

        $manager->flush();
    }
}
