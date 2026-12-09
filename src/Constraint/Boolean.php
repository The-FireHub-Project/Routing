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

/**
 * ### Matches and converts boolean route parameters
 *
 * Accepts canonical boolean representations expressed as lowercase boolean literals or binary digits.
 *
 * The values 'true' and '1' are converted to true, while 'false' and '0' are converted to false.
 *
 * Boolean representations are case-sensitive and must not contain whitespace.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\Constraint<bool>
 */
final readonly class Boolean implements Constraint {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Boolean();
     *
     * $constraint->matches('true');  // true
     * $constraint->matches('false'); // true
     * $constraint->matches('1');     // true
     * $constraint->matches('yes');   // false
     * </code>
     *
     * @since 1.0.0
     */
    public function matches (string $value):bool {

        return match ($value) {
            'true', 'false', '1', '0' => true,
            default => false
        };

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $constraint = new Boolean();
     *
     * $constraint->convert('true');
     * // bool(true)
     *
     * $constraint->convert('0');
     * // bool(false)
     * </code>
     *
     * @since 1.0.0
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterValueException If the value is not a valid boolean
     * representation.
     *
     * @return bool Converted boolean value.
     */
    public function convert (string $value):bool {

        return match ($value) {
            'true', '1' => true,
            'false', '0' => false,
            default => throw new InvalidParameterValueException(
                'The route parameter must be a valid boolean value.'
            )
        };

    }

}