<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5
 * @package Configuration
 */

namespace FireHub\Configuration;

use FireHub\Core\Type\StringValue;
use FireHub\Configuration\Exception\InvalidPathException;
use FireHub\Runtime;

/**
 * ### Configuration path
 *
 * Represents an immutable logical path to a configuration value.
 *
 * Configuration paths use dots as segment separators regardless of the underlying configuration storage
 * representation or storage strategy.
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\StringValue<non-empty-string>
 */
final readonly class Path extends StringValue {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() As a guard.
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the configuration path.
     *
     * @param non-empty-string $value <p>
     * Logical configuration path.
     * </p>
     *
     * @throws \FireHub\Configuration\Exception\InvalidPathException If the configuration path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (
        private string $value
    ) {

        $this->guard(
            fn() => Runtime\Str\SB\Regex::match(
                '/\A[a-zA-Z0-9_-]+(?:\.[a-zA-Z0-9_-]+)*\z/',
                $value
            ),
            fn() => new InvalidPathException
        );

    }

    /**
     * ### Gets the final path segment
     *
     * <code>
     * new Path('database.mysql.host')->name();
     * // 'host'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Path::segments() To get the path segments.
     * @uses \FireHub\Runtime\Arr\Access::lastKey() To get the last key in the segments array.
     *
     * @return non-empty-string Final path segment.
     */
    public function name ():string {

        $segments = $this->segments();

        /** @var non-negative-int $key */
        $key = Runtime\Arr\Access::lastKey($segments);

        return $segments[$key]; // @phpstan-ignore offsetAccess.notFound

    }

    /**
     * ### Gets the parent configuration path
     *
     * <code>
     * new Path('database.mysql.host')->parent();
     * // Path('database.mysql')
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Path::segments() To get the path segments.
     * @uses \FireHub\Runtime\Arr\Inspection::count() To get the number of segments.
     * @uses \FireHub\Runtime\Arr\Mutation::pop() To remove the last segment from the segments array.
     * @uses \FireHub\Runtime\Str\SB\Delimiter::implode() To join the segments back into a path.
     *
     * @throws \FireHub\Configuration\Exception\InvalidPathException If the configuration path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return null|self Parent path or null if no parent path exists.
     */
    public function parent ():?self {

        $segments = $this->segments();

        if (Runtime\Arr\Inspection::count($segments) === 1)
            return null;

        Runtime\Arr\Mutation::pop($segments);

        /** @var non-empty-string $value */
        $value = Runtime\Str\SB\Delimiter::implode($segments, '.');

        return new self($value);

    }

    /**
     * ### Gets the configuration path depth
     *
     * <code>
     * new Path('database.mysql.host')->depth();
     * // 3
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Configuration\Path::segments() To get the path segments.
     * @uses \FireHub\Runtime\Arr\Inspection::count() To get the number of path segments.
     *
     * @return positive-int Number of path segments.
     */
    public function depth ():int {

        /** @var positive-int */
        return Runtime\Arr\Inspection::count($this->segments());

    }

    /**
     * ### Joins another path to this configuration path
     *
     * <code>
     * new Path('database')->join('mysql.host');
     * // Path('database.mysql.host')
     * </code>
     *
     * @since 1.0.0
     *
     * @param string|self $path <p>
     * Configuration path to append.
     * </p>
     *
     * @throws \FireHub\Configuration\Exception\InvalidPathException If the configuration path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return self Combined configuration path.
     */
    public function join (string|self $path):self {

        $path = $path instanceof self
            ? $path->value()
            : $path;

        return new self($this->value.'.'.$path);

    }

    /**
     * ### Gets the configuration path segments
     *
     * <code>
     * new Path('database.mysql.host')->segments();
     * // ['database', 'mysql', 'host']
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Delimiter::explode() To split the path into segments.
     *
     * @return non-empty-list<non-empty-string> Configuration path segments.
     */
    public function segments ():array {

        /** @var non-empty-list<non-empty-string> */
        return Runtime\Str\SB\Delimiter::explode($this->value, '.');

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}