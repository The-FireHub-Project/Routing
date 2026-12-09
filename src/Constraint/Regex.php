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
    InvalidParameterValueException, InvalidRegularExpressionException
};
use FireHub\Runtime;

use function preg_match;

/**
 * ### Matches route parameters against a regular expression
 *
 * Accepts strings satisfying a configurable Perl-compatible regular expression.
 *
 * Regular expressions must include valid delimiters and may contain supported pattern modifiers.
 *
 * Parameter values are preserved in their original form without normalization or conversion.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<string>
 */
final readonly class Regex implements Constraint {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the regular expression.
     *
     * @param non-empty-string $pattern <p>
     * Regular expression used to validate route parameters.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidRegularExpressionException If the regular expression is invalid.
     *
     * @return void
     */
    public function __construct (
        private string $pattern
    ) {

        if (@Runtime\Str\SB\Regex::match($pattern, '') === false)
            throw new InvalidRegularExpressionException;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Regex('/\A[A-Z]{3}[0-9]{4}\z/');
     *
     * $constraint->matches('ABC1234'); // true
     * $constraint->matches('abc1234'); // false
     * $constraint->matches('ABC123');  // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To match the value against the regular expression.
     */
    public function matches (string $value):bool {

        return Runtime\Str\SB\Regex::match(
            $this->pattern,
            $value
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Regex('/\A[A-Z]{3}[0-9]{4}\z/');
     *
     * $constraint->convert('ABC1234');
     *
     * // 'ABC1234'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Regex::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value does not match the regular
     * expression.
     *
     * @return string Original parameter value.
     */
    public function convert (string $value):string {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter does not match the regular expression.'
            );

        return $value;

    }

}