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

namespace FireHub\Routing\Route\Parameter;

use FireHub\Core\Type\ValueObject;
use FireHub\Routing\Exception\InvalidParameterNameException;
use FireHub\Runtime;

/**
 * ### Represents a validated routing parameter name
 *
 * Encapsulates an immutable identifier used to reference parameters extracted during the route matching process.
 *
 * Parameter names are case-sensitive and preserve their original values.
 *
 * A parameter name must begin with an ASCII letter or an underscore and may contain ASCII letters, digits,
 * and underscores.
 *
 * <code>
 * $name = new Name('user_id');
 *
 * $name->value();
 *
 * // 'user_id'
 * </code>
 *
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\ValueObject<non-empty-string>
 */
final readonly class Name extends ValueObject {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() To enforce parameter name invariants.
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the parameter name.
     *
     * @param non-empty-string $value <p>
     * Routing parameter name.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidParameterNameException If the parameter name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (
        private string $value
    ) {

        $this->guard(
            fn():bool => Runtime\Str\SB\Regex::match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $value),
            fn() => new InvalidParameterNameException(
                'Parameter name must begin with an ASCII letter or an underscore and may contain only ASCII letters, digits, and underscores.'
            )
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $name = new Name('user_id');
     *
     * $name->value();
     *
     * // 'user_id'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}