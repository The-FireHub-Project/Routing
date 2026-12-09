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

namespace FireHub\Routing\Constraint;

use FireHub\Core\Boundary\Routing\Constraint;
use FireHub\Routing\Exception\InvalidParameterValueException;
use FireHub\Runtime;

/**
 * ### Matches decimal route parameters
 *
 * Accepts signed decimal numbers containing an integer part and an optional fractional part.
 *
 * Positive and negative numbers are supported.
 *
 * Parameter values are preserved as strings to retain their original decimal precision and scale.
 *
 * Leading zeros in the integer part, positive signs, whitespace, and scientific notation are rejected.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<non-empty-string>
 */
final readonly class Decimal implements Constraint {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Decimal();
     *
     * $constraint->matches('123.45');  // true
     * $constraint->matches('-123.45'); // true
     * $constraint->matches('123');     // true
     * $constraint->matches('1e3');     // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the decimal representation.
     */
    public function matches (string $value):bool {

        return Runtime\Str\SB\Regex::match(
            '/\A-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?\z/',
            $value
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Decimal();
     *
     * $constraint->convert('123.4500');
     *
     * // '123.4500'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Decimal::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not a valid decimal number.
     *
     * @return non-empty-string Original parameter value.
     */
    public function convert (string $value):string {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must be a valid decimal number.'
            );

        /** @var non-empty-string $value */
        return $value;

    }

}