<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.2
 * @package Configuration
 */

namespace FireHub\Configuration;

use FireHub\Core\Boundary\Configuration as ConfigurationBoundary;
use FireHub\Core\Boundary\Type\DataStructure\Collection;
use FireHub\Core\Boundary\Capability\Access\KeyAccess;
use FireHub\Core\Type\Maybe;
use FireHub\Foundation\Maybe\ {
    None, Some
};
use FireHub\Runtime;
use Traversable;

/**
 * ### Provides hierarchical configuration access
 *
 * Configuration provides read-only access to configuration values through individual keys and hierarchical paths
 * while delegating fundamental collection operations to an underlying keyed data structure.
 *
 * The underlying data structure determines how configuration values are stored and retrieved, while the
 * configuration implementation defines hierarchical access and configuration-specific behavior.
 *
 * <code>
 * $storage = DS::map()->arr([
 *     'app' => [
 *         'name' => 'FireHub',
 *         'debug' => false
 *     ],
 *     'database' => [
 *         'host' => 'localhost',
 *         'port' => 3306
 *     ]
 * ]);
 *
 * $storage->freeze();
 *
 * $configuration = new Configuration($storage);
 *
 * $configuration->has('app');
 * // true
 *
 * $configuration->get('app')->value();
 * // ['name' => 'FireHub', 'debug' => false]
 *
 * $configuration->hasPath(new Path('database.host'));
 * // true
 *
 * $configuration->getPath(new Path('database.port'))->value();
 * // 3306
 *
 * $configuration->getPath(new Path('database.password'))->isNone();
 * // true
 *
 * $configuration->size();
 * // 2
 * </code>
 *
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Configuration<array-key, \FireHub\Configuration\Path, null|scalar|array<array-key, mixed>>
 *
 * @phpstan-type StorageType = (
 *     \FireHub\Core\Boundary\Type\DataStructure\Collection<array-key, null|scalar|array<array-key, mixed>>
 *     &\FireHub\Core\Boundary\Capability\Access\KeyAccess<array-key, null|scalar|array<array-key, mixed>>
 * )
 */
final readonly class Configuration implements ConfigurationBoundary {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param StorageType $storage <p>
     * The underlying configuration data structure.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Collection&KeyAccess $storage
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->toArray();
     * // [
     * //     'app' => [
     * //         'name' => 'FireHub',
     * //         'debug' => false
     * //     ],
     * //     'database' => [
     * //         'host' => 'localhost',
     * //         'port' => 3306
     * //     ]
     * // ]
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Configuration::getIterator() To retrieve the configuration entries.
     * @uses \FireHub\Runtime\Iterator::toArray() To materialize the configuration entries.
     */
    public function toArray ():array {

        return Runtime\Iterator::toArray($this->getIterator());

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->isEmpty();
     * // false
     *
     * new Configuration(DS::map()->empty())->isEmpty();
     * // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Capability\Measurement\Metrics::isEmpty() To check if the storage is empty.
     */
    public function isEmpty ():bool {

        return $this->storage->isEmpty();

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->size();
     * // 2
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Capability\Measurement\Metrics::size() To retrieve the number of entries.
     */
    public function size ():int {

        return $this->storage->size();

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->has('app');
     * // true
     *
     * $configuration->has('unknown');
     * // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Capability\Access\KeyAccess::has() To check if the key exists.
     */
    public function has (mixed $key):bool {

        return $this->storage->has($key);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->get('app')->value();
     * // ['name' => 'FireHub', 'debug' => false]
     *
     * $configuration->get('unknown')->isNone();
     * // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Capability\Access\KeyAccess::get() To retrieve the associated value.
     */
    public function get (mixed $key):Maybe {

        return $this->storage->get($key);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->hasPath(new Path('app.name'));
     * // true
     *
     * $configuration->hasPath(new Path('app.unknown'));
     * // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Configuration::getPath() To resolve the configuration path.
     * @uses \FireHub\Core\Type\Maybe::isSome() To determine whether the value exists.
     */
    public function hasPath (mixed $path):bool {

        return $this->getPath($path)->isSome();

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $configuration->getPath(new Path('app.name'))->value();
     * // 'FireHub'
     *
     * $configuration->getPath(new Path('app.debug'))->value();
     * // false
     *
     * $configuration->getPath(new Path('app.unknown'))->isNone();
     * // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Path::segments() To retrieve the configuration path segments.
     * @uses \FireHub\Configuration\Configuration::get() To retrieve the root configuration value.
     * @uses \FireHub\Core\Type\Maybe::isNone() To determine whether the root value exists.
     * @uses \FireHub\Core\Type\Maybe::value() To retrieve the contained value.
     * @uses \FireHub\Foundation\Maybe\None To represent a missing configuration value.
     * @uses \FireHub\Foundation\Maybe\Some To represent an existing configuration value.
     * @uses \FireHub\Runtime\DataIs::array() To check if the root value is an array.
     * @uses \FireHub\Runtime\Arr\Access::keyExists() To check if the key exists in the array.
     */
    public function getPath (mixed $path):Maybe {

        if (!$path instanceof Path)
            return new None;

        $segments = $path->segments();

        $result = $this->get($segments[0]);

        if ($result->isNone())
            /** @var \FireHub\Core\Type\Maybe<null|scalar|array<array-key, mixed>> $result */
            return $result;

        $value = $result->value();

        foreach ($segments as $index => $segment) {

            if ($index === 0)
                continue;

            if (!Runtime\DataIs::array($value) || !Runtime\Arr\Access::keyExists($value, $segment))
                return new None;

            $value = $value[$segment]; // @phpstan-ignore offsetAccess.notFound

        }

        /** @var \FireHub\Foundation\Maybe\Some<null|scalar|array<array-key, mixed>> */
        return new Some($value);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Type\Enumerable::getIterator() To iterate over the configuration entries.
     */
    public function getIterator ():Traversable {

        yield from $this->storage->getIterator();

    }

}