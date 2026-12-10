<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.3
 * @package Configuration
 */

namespace FireHub\Configuration\Exception;

use FireHub\Core\Exception\Runtime\InvalidArgumentException;

/**
 * ### Indicates an invalid configuration path
 *
 * Thrown when a configuration path does not satisfy the required structural or syntactical constraints.
 * @since 1.0.0
 */
final class InvalidPathException extends InvalidArgumentException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Invalid configuration path.';

}