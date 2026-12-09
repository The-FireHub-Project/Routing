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

namespace FireHub\Routing\Pattern;

use FireHub\Core\Boundary\Routing\Pattern;
use FireHub\Core\Type\ValueObject;
use FireHub\Routing\Exception\InvalidPatternException;

/**
 * ### Represents an exact routing pattern
 *
 * Encapsulates an immutable, non-empty routing expression used for exact matching against an input value.
 *
 * Exact patterns are case-sensitive and do not contain named parameters or wildcard segments.
 *
 * The original value is preserved without normalization, parsing, or transport-specific interpretation.
 *
 * Exact patterns describe matching criteria without performing the matching process.
 *
 * <code>
 * $pattern = new Exact('cache.clear');
 *
 * $pattern->value();
 *
 * // 'cache.clear'
 * </code>
 *
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\ValueObject<non-empty-string>
 */
final readonly class Exact extends ValueObject implements Pattern {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() To enforce exact pattern invariants.
     *
     * @param non-empty-string $value <p>
     * Exact routing pattern.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidPatternException If the pattern is empty.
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
            fn() => new InvalidPatternException(
                'Exact routing pattern cannot be empty.'
            )
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $pattern = new Exact('cache.clear');
     *
     * $pattern->signature();
     *
     * // 'exact:cache.clear'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Signature::fromExact() To generate the exact pattern signature.
     */
    public function signature ():string {

        return Signature::fromExact($this->value);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $pattern = new Exact('cache.clear');
     *
     * $pattern->value();
     *
     * // 'cache.clear'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}