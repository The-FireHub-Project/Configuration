<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=7.0
 * @package Configuration
 */

namespace FireHub\Configuration;

use FireHub\Core\Boundary\Capability\ {
    Access\KeyAccess, Access\PathAccess,
    Conversion\Arrayable,
    Measurement\Metrics,
    Iteration
};

/**
 * ### Defines the configuration storage mechanism
 *
 * A configuration storage provides the underlying mechanism used to organize, retain, and access hierarchical
 * configuration values.
 *
 * The storage contract abstracts the physical representation of configuration values, allowing different storage
 * strategies to be used without changing the public configuration behavior.
 *
 * Configuration storage represents a read-only snapshot and does not expose capabilities for modifying its stored
 * values after construction.
 * @since 1.0.0
 *
 * @template TKey of array-key
 * @template TPath
 * @template TValue of null|scalar|array<array-key, mixed>
 *
 * @extends \FireHub\Core\Boundary\Capability\Iteration<TKey, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Conversion\Arrayable<TKey, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Access\KeyAccess<TKey, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Access\PathAccess<TPath, TValue>
 */
interface Storage extends Iteration, Arrayable, Metrics, KeyAccess, PathAccess {}