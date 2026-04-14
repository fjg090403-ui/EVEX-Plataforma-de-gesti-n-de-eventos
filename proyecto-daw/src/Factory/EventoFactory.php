<?php

namespace App\Factory;

use App\Entity\Evento;
use App\Repository\EventoRepository;
use Doctrine\ORM\EntityRepository;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;
use Zenstruck\Foundry\Persistence\Proxy;
use Zenstruck\Foundry\Persistence\ProxyRepositoryDecorator;

/**
 * @extends PersistentProxyObjectFactory<Evento>
 *
 * @method        Evento|Proxy create(array|callable $attributes = [])
 * @method static Evento|Proxy createOne(array $attributes = [])
 * @method static Evento|Proxy find(object|array|mixed $criteria)
 * @method static Evento|Proxy findOrCreate(array $attributes)
 * @method static Evento|Proxy first(string $sortedField = 'id')
 * @method static Evento|Proxy last(string $sortedField = 'id')
 * @method static Evento|Proxy random(array $attributes = [])
 * @method static Evento|Proxy randomOrCreate(array $attributes = [])
 * @method static EventoRepository|ProxyRepositoryDecorator repository()
 * @method static Evento[]|Proxy[] all()
 * @method static Evento[]|Proxy[] createMany(int $number, array|callable $attributes = [])
 * @method static Evento[]|Proxy[] createSequence(iterable|callable $sequence)
 * @method static Evento[]|Proxy[] findBy(array $attributes)
 * @method static Evento[]|Proxy[] randomRange(int $min, int $max, array $attributes = [])
 * @method static Evento[]|Proxy[] randomSet(int $number, array $attributes = [])
 */
final class EventoFactory extends PersistentProxyObjectFactory{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Evento::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        return [
            'aforo' => self::faker()->randomNumber(),
            'categoria' => CategoriaFactory::random(),
            'descripcion' => self::faker()->text(),
            'nombre' => self::faker()->name(255),
            'fecha' => self::faker()->dateTimeBetween('now', '+1 year'),
        ];
    }
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Evento $evento): void {})
        ;
    }
}
