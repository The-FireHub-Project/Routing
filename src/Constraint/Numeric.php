<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5
 * @package Routing
 */

namespace FireHub\Routing\Constraint;

use FireHub\Core\Boundary\Routing\Constraint;
use FireHub\Routing\Exception\InvalidParameterValueException;

/**
 * ### Matches and converts numeric route parameters
 *
 * Accepts signed decimal numbers representable as native PHP integer or finite floating-point values.
 *
 * Integer conversion takes precedence over floating-point conversion whenever the supplied value satisfies
 * the integer constraint.
 *
 * Leading zeros, positive signs, whitespace, scientific notation, and non-finite values are rejected.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<int|float>
 */
final readonly class Numeric implements Constraint {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\Routing\Constraint\Integer $integer <p>
     * Integer routing constraint.
     * </p>
     * @param \FireHub\Routing\Constraint\FloatNumber $float <p>
     * Floating-point routing constraint.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Integer $integer = new Integer,
        private FloatNumber $float = new FloatNumber
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Numeric();
     *
     * $constraint->matches('123');   // true
     * $constraint->matches('12.5');  // true
     * $constraint->matches('-12.5'); // true
     * $constraint->matches('abc');   // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Integer::matches() To validate integer values.
     * @uses \FireHub\Routing\Constraint\FloatNumber::matches() To validate floating-point values.
     */
    public function matches (string $value):bool {

        return $this->integer->matches($value)
            || $this->float->matches($value);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Numeric();
     *
     * $constraint->convert('123');
     * // int(123)
     *
     * $constraint->convert('123.45');
     * // float(123.45)
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Integer::matches() To determine whether integer conversion is possible.
     * @uses \FireHub\Routing\Constraint\Integer::convert() To convert integer values.
     * @uses \FireHub\Routing\Constraint\FloatNumber::matches() To determine whether floating-point conversion is
     * possible.
     * @uses \FireHub\Routing\Constraint\FloatNumber::convert() To convert floating-point values.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not a valid numeric value.
     *
     * @return int|float Converted numeric value.
     */
    public function convert (string $value):int|float {

        if ($this->integer->matches($value))
            return $this->integer->convert($value);

        if ($this->float->matches($value))
            return $this->float->convert($value);

        throw new InvalidParameterValueException(
            'The route parameter must be a valid numeric value.'
        );

    }

}