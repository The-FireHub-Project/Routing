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

use function is_finite;

/**
 * ### Matches and converts floating-point route parameters
 *
 * Accepts canonical signed decimal numbers containing an integer part and an optional fractional part.
 *
 * Positive and negative numbers are supported.
 *
 * Leading zeros, positive signs, whitespace, scientific notation, and non-finite values are rejected.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<float>
 */
final readonly class FloatNumber implements Constraint {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new FloatNumber();
     *
     * $constraint->matches('12.5');  // true
     * $constraint->matches('-12.5'); // true
     * $constraint->matches('12');    // true
     * $constraint->matches('1e3');   // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the decimal representation.
     * @uses \FireHub\Runtime\Math::isFinite() To validate the value is a finite number.
     */
    public function matches (string $value):bool {

        if (!Runtime\Str\SB\Regex::match(
            '/\A-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?\z/',
            $value
        )) return false;

        return Runtime\Math::isFinite((float)$value);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new FloatNumber();
     *
     * $constraint->convert('12.5');
     *
     * // float(12.5)
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\FloatNumber::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not a valid finite
     * floating-point number.
     *
     * @return float Converted floating-point number.
     */
    public function convert (string $value):float {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must be a valid finite floating-point number.'
            );

        return (float)$value;

    }

}