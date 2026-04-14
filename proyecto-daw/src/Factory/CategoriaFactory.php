<?php

namespace App\Factory;

use App\Entity\Categoria;
use App\Repository\CategoriaRepository;
use Doctrine\ORM\EntityRepository;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;
use Zenstruck\Foundry\Persistence\Proxy;
use Zenstruck\Foundry\Persistence\ProxyRepositoryDecorator;

/**
 * @extends PersistentProxyObjectFactory<Categoria>
 *
 * @method        Categoria|Proxy create(array|callable $attributes = [])
 * @method static Categoria|Proxy createOne(array $attributes = [])
 * @method static Categoria|Proxy find(object|array|mixed $criteria)
 * @method static Categoria|Proxy findOrCreate(array $attributes)
 * @method static Categoria|Proxy first(string $sortedField = 'id')
 * @method static Categoria|Proxy last(string $sortedField = 'id')
 * @method static Categoria|Proxy random(array $attributes = [])
 * @method static Categoria|Proxy randomOrCreate(array $attributes = [])
 * @method static CategoriaRepository|ProxyRepositoryDecorator repository()
 * @method static Categoria[]|Proxy[] all()
 * @method static Categoria[]|Proxy[] createMany(int $number, array|callable $attributes = [])
 * @method static Categoria[]|Proxy[] createSequence(iterable|callable $sequence)
 * @method static Categoria[]|Proxy[] findBy(array $attributes)
 * @method static Categoria[]|Proxy[] randomRange(int $min, int $max, array $attributes = [])
 * @method static Categoria[]|Proxy[] randomSet(int $number, array $attributes = [])
 */
final class CategoriaFactory extends PersistentProxyObjectFactory{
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
        return Categoria::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    protected function defaults(): array|callable
    {
        return [
            'descripcion' => self::faker()->text(),
            'nombre' => self::faker()->word(255),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Categoria $categoria): void {})
        ;
    }
}
