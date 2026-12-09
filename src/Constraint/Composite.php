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
 * ### Combines multiple routing constraints
 *
 * Accepts parameter values satisfying the primary constraint and all additional constraints.
 *
 * All constraints validate the original parameter value independently.
 *
 * The primary constraint determines the resulting parameter type and performs the final conversion.
 * @since 1.0.0
 *
 * @template TValue of scalar
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<TValue>
 */
final readonly class Composite implements Constraint {

    /**
     * ### Additional routing constraints
     * @since 1.0.0
     *
     * @var list<\FireHub\Core\Boundary\Routing\Constraint<scalar>>
     */
    private array $constraints;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Access::values() To remove the keys from the array.
     *
     * @param \FireHub\Core\Boundary\Routing\Constraint<TValue> $primary <p>
     * Primary constraint responsible for validation and conversion.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Constraint<scalar> ...$constraints <p>
     * Additional constraints responsible for parameter validation.
     * </p>
     */
    public function __construct (
        private Constraint $primary,
        Constraint ...$constraints
    ) {

        $this->constraints = Runtime\Arr\Access::values($constraints);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Composite(
     *     new Integer(),
     *     new Regex('/\A[1-9][0-9]{2}\z/')
     * );
     *
     * $constraint->matches('123');  // true
     * $constraint->matches('12');   // false
     * $constraint->matches('1234'); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Constraint::matches() To validate the parameter value.
     */
    public function matches (string $value):bool {

        if (!$this->primary->matches($value))
            return false;

        foreach ($this->constraints as $constraint)
            if (!$constraint->matches($value))
                return false;

        return true;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Composite(
     *     new Integer(),
     *     new Regex('/\A[1-9][0-9]{2}\z/')
     * );
     *
     * $constraint->convert('123');
     *
     * // int(123)
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Composite::matches() To validate the parameter value.
     * @uses \FireHub\Core\Boundary\Routing\Constraint::convert() To convert the parameter value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value does not satisfy all
     * routing constraints.
     *
     * @return TValue Converted parameter value.
     */
    public function convert (string $value):int|float|string|bool {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must satisfy all routing constraints.'
            );

        return $this->primary->convert($value);

    }

}