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
use FireHub\Routing\Exception\ {
    InvalidParameterValueException, InvalidEnumerationException
};
use FireHub\Runtime;

/**
 * ### Matches route parameters against a predefined set of values
 *
 * Accepts strings matching one of the explicitly allowed values supplied during construction.
 *
 * Value comparison is strict and case-sensitive.
 *
 * Parameter values are preserved in their original form without normalization or conversion.
 * @since 1.0.0
 *
 * @template TValue of string
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<TValue>
 */
final readonly class Enumeration implements Constraint {

    /**
     * ### Allowed parameter values
     * @since 1.0.0
     *
     * @var list<TValue>
     */
    private array $values;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Access::values() To remove the keys from the array.
     *
     * @param TValue ...$values <p>
     * Allowed parameter values.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidEnumerationException If no allowed values are supplied.
     *
     * @return void
     */
    public function __construct (string ...$values) {

        if ($values === [])
            throw new InvalidEnumerationException;

        $this->values = Runtime\Arr\Access::values([...$values]);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Enumeration('hr', 'en', 'de');
     *
     * $constraint->matches('hr'); // true
     * $constraint->matches('en'); // true
     * $constraint->matches('fr'); // false
     * $constraint->matches('HR'); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::inArray() To validate the value.
     */
    public function matches (string $value):bool {

        return Runtime\Arr\Inspection::inArray($this->values, $value);

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Enumeration('json', 'xml', 'html');
     *
     * $constraint->convert('json');
     *
     * // 'json'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Enumeration::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not explicitly allowed.
     *
     * @return TValue Original parameter value.
     */
    public function convert (string $value):string {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must match one of the allowed values.'
            );

        /** @var TValue $value */
        return $value;

    }

}