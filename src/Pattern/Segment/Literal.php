<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.2
 * @package Routing
 */

namespace FireHub\Routing\Pattern\Segment;

use FireHub\Core\Type\ValueObject;
use FireHub\Routing\Exception\InvalidSegmentException;

/**
 * ### Represents a literal routing pattern segment
 *
 * Encapsulates an immutable, non-empty segment used for exact matching against an input segment.
 *
 * Literal segments are case-sensitive and preserve their original values.
 *
 * Segment normalization and transport-specific validation are the responsibility of the corresponding adapter
 * or pattern parser.
 *
 * <code>
 * $segment = new Literal('users');
 *
 * $segment->value();
 *
 * // 'users'
 * </code>
 *
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\ValueObject<non-empty-string>
 */
final readonly class Literal extends ValueObject {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() To enforce literal segment invariants.
     *
     * @param non-empty-string $value <p>
     * Literal routing pattern segment.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidSegmentException If the segment is empty.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (
        private string $value
    ) {

        $this->guard(
            fn():bool => $value !== '',
            fn() => new InvalidSegmentException(
                'Literal routing pattern segment cannot be empty.'
            )
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $segment = new Literal('users');
     *
     * $segment->value();
     *
     * // 'users'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}