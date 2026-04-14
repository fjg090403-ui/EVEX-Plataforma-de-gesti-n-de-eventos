<?php

namespace App\Entity;

use App\Repository\UsuarioRepository;

use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Notificacion;

#[ORM\Entity(repositoryClass: UsuarioRepository::class)]
class Usuario implements PasswordAuthenticatedUserInterface, UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $usuario = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $correoElectronico = null;

    #[ORM\Column(length: 255)]
    private ?string $contrasena = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $fechaNacimiento = null;

    #[ORM\Column(length: 255)]
    private ?string $dni = null;

    // Cambio en la propiedad eventos para que sea compatible con Doctrine
    #[ORM\ManyToMany(targetEntity: Evento::class, inversedBy: 'usuarios')]
    private Collection $eventos;

    #[ORM\Column(type: 'boolean')]
    private bool $administrador = false;

    #[ORM\Column]
    private ?bool $superAdmin = null;

    #[ORM\OneToMany(targetEntity: Notificacion::class, mappedBy: 'admin', cascade: ['persist'], orphanRemoval: true)]
    private Collection $notificaciones;


    public function __construct()
    {

        $this->eventos = new ArrayCollection();
        $this->notificaciones = new ArrayCollection();

    }
    public function getNotificaciones(): Collection
    {
        return $this->notificaciones;
    }

    public function addNotificacion(Notificacion $notificacion): self
    {
        if (!$this->notificaciones->contains($notificacion)) {
            $this->notificaciones[] = $notificacion;
            $notificacion->setAdmin($this);
        }

        return $this;
    }

    public function removeNotificacion(Notificacion $notificacion): self
    {
        if ($this->notificaciones->removeElement($notificacion)) {
            if ($notificacion->getAdmin() === $this) {
                $notificacion->setAdmin(null);
            }
        }

        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getUsuario(): ?string
    {
        return $this->usuario;
    }

    public function setUsuario(string $usuario): static
    {
        $this->usuario = $usuario;
        return $this;
    }

    public function getCorreoElectronico(): ?string
    {
        return $this->correoElectronico;
    }

    public function setCorreoElectronico(string $correoElectronico): static
    {
        $this->correoElectronico = $correoElectronico;
        return $this;
    }

    public function getFechaNacimiento(): ?\DateTimeInterface
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(?\DateTimeInterface $fechaNacimiento): self
    {
        $this->fechaNacimiento = $fechaNacimiento;

        return $this;
    }

    public function getDni(): ?string
    {
        return $this->dni;
    }

    public function setDni(?string $dni): void
    {
        $this->dni = $dni;
    }


    public function getContrasena(): ?string
    {
        return $this->contrasena;
    }

    public function setContrasena(string $contrasena): static
    {
        $this->contrasena = $contrasena;
        return $this;
    }

    public function setPassword(string $contrasena): static
    {
        $this->contrasena = $contrasena;
        return $this;
    }

    public function getRoles(): array
    {
        $roles = ['ROLE_USER']; // Todos los usuarios tienen el rol ROLE_USER

        if ($this->isAdministrador()) {
            $roles[] = 'ROLE_ADMIN'; // Si el usuario es administrador, le asignamos ROLE_ADMIN
        }

        if ($this->superAdmin){
            $roles[] = 'ROLE_ADMIN';
            $roles[] = 'ROLE_SUPERADMIN';
        }

        return array_unique($roles); // Retornamos los roles sin duplicados
    }

    public function setRoles(array $roles): static
    {
        // No es necesario almacenar los roles en la base de datos
        return $this;
    }

    public function getUsername(): string
    {
        return $this->usuario;
    }

    public function eraseCredentials(): void
    {
        // Limpiar datos temporales sensibles si es necesario
    }

    public function getEventos(): Collection
    {
        return $this->eventos;
    }

    public function addEvento(Evento $evento): static
    {
        if (!$this->eventos->contains($evento)) {
            $this->eventos->add($evento);
        }

        return $this;
    }

    public function removeEvento(Evento $evento): static
    {
        $this->eventos->removeElement($evento);
        return $this;
    }

    public function isAdministrador(): bool
    {
        return $this->administrador;
    }

    public function setAdministrador(bool $administrador): static
    {
        $this->administrador = $administrador;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->usuario;
    }

    public function getSalt()
    {
        // TODO: Implement getSalt() method.
    }

    public function isSuperAdmin(): ?bool
    {
        return $this->superAdmin;
    }

    public function setSuperAdmin(bool $superAdmin): static
    {
        $this->superAdmin = $superAdmin;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->contrasena;
    }
}
