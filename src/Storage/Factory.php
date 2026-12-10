<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=7.4
 * @package Configuration
 */

namespace FireHub\Configuration\Storage;

use FireHub\Configuration\Storage;

/**
 * ### Defines the configuration storage factory
 *
 * A storage factory provides a mechanism for constructing configuration storage instances independently of their
 * concrete implementations and underlying storage representations.
 *
 * The factory receives configuration values and constructs a read-only storage snapshot using its associated storage
 * strategy.
 * @since 1.0.0
 *
 * @template TKey of array-key
 * @template TPath
 * @template TValue of null|scalar|array<array-key, mixed>
 */
interface Factory {

    /**
     * ### Creates a configuration storage instance
     *
     * Constructs a read-only storage snapshot from the provided configuration values.
     * @since 1.0.0
     *
     * @param array<TKey, TValue> $values <p>
     * Configuration values to store.
     * </p>
     *
     * @return \FireHub\Configuration\Storage<TKey, TPath, TValue> The constructed storage instance.
     */
    public function create (array $values):Storage;

}