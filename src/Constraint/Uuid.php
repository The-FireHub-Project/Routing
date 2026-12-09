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
 * ### Matches UUID route parameters
 *
 * Accepts UUID versions 1 through 8 in their standard hexadecimal representation as defined by RFC 9562.
 *
 * Nil and Max UUID values are also supported.
 *
 * Uppercase and lowercase hexadecimal characters are accepted and preserved in their original form.
 * @since 1.0.0
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562.html RFC 9562
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<non-empty-string>
 */
final readonly class Uuid implements Constraint {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Uuid();
     *
     * $constraint->matches('550e8400-e29b-41d4-a716-446655440000');
     * // true
     *
     * $constraint->matches('invalid-uuid');
     * // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the UUID representation.
     */
    public function matches (string $value):bool {

        if (
            $value === '00000000-0000-0000-0000-000000000000'
            || $value === 'ffffffff-ffff-ffff-ffff-ffffffffffff'
            || $value === 'FFFFFFFF-FFFF-FFFF-FFFF-FFFFFFFFFFFF'
        ) return true;

        return Runtime\Str\SB\Regex::match(
            '/\A(?:[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}|'
            .'ffffffff-ffff-ffff-ffff-ffffffffffff)\z/i',
            $value
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Uuid();
     *
     * $constraint->convert('550e8400-e29b-41d4-a716-446655440000');
     *
     * // '550e8400-e29b-41d4-a716-446655440000'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Constraint\Uuid::matches() To validate the value.
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not a supported UUID.
     *
     * @return non-empty-string Original parameter value.
     */
    public function convert (string $value):string {

        if (!$this->matches($value))
            throw new InvalidParameterValueException(
                'The route parameter must be a valid UUID.'
            );

        /** @var non-empty-string $value */
        return $value;

    }

}