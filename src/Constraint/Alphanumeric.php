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
 * ### Matches alphanumeric route parameters
 *
 * Accepts non-empty strings containing exclusively uppercase and lowercase ASCII letters and decimal digits.
 *
 * Whitespace, punctuation, and non-ASCII characters are not accepted.
 *
 * Parameter values are preserved in their original form without case normalization or numeric conversion.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<non-empty-string>
 */
final readonly class Alphanumeric implements Constraint {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Alphanumeric();
     *
     * $constraint->matches('FireHub123'); // true
     * $constraint->matches('FireHub');    // true
     * $constraint->matches('123');        // true
     * $constraint->matches('Fire-Hub');   // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate alphanumeric characters.
     */
    public function matches (string $value):bool {

        return Runtime\Str\SB\Regex::match(
            '/\A[a-zA-Z0-9]+\z/',
            $value
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Alphanumeric();
     *
     * $constraint->convert('FireHub00123');
     *
     * // 'FireHub00123'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Alphanumeric::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value does not contain exclusively
     * ASCII letters and decimal digits.
     *
     * @return non-empty-string Original parameter value.
     */
    public function convert (string $value):string {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must contain only ASCII letters and decimal digits.'
            );

        /** @var non-empty-string $value */
        return $value;

    }

}