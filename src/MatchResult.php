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

namespace FireHub\Routing;

use FireHub\Core\Boundary\Routing\ {
    MatchResult as MatchResultContract, Route
};

/**
 * ### Represents a successful routing match
 *
 * Encapsulates a matched route and its extracted parameter values.
 *
 * Parameter values may be validated and converted by their associated constraints during the route matching process.
 *
 * A match result preserves the concrete route type and provides access to individual parameters without performing
 * additional validation or conversion.
 *
 * Match results are independent of transport-specific execution and handler invocation.
 *
 * <code>
 * $result = new MatchResult(
 *     $route,
 *     ['id' => 123]
 * );
 *
 * $result->parameter('id');
 *
 * // 123
 * </code>
 *
 * @since 1.0.0
 *
 * @template-covariant TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
 * @implements \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 */
final readonly class MatchResult implements MatchResultContract {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param TRoute $route <p>
     * Matched route.
     * </p>
     * @param array<non-empty-string, scalar> $parameters [optional] <p>
     * Extracted routing parameter values.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Route $route,
        private array $parameters = []
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $result->route();
     * </code>
     *
     * @since 1.0.0
     *
     * @return TRoute Matched route.
     */
    public function route ():Route {

        return $this->route;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $result->parameters();
     *
     * // ['id' => 123, 'active' => true]
     * </code>
     *
     * @since 1.0.0
     *
     * @return array<non-empty-string, scalar> Extracted routing parameters.
     */
    public function parameters ():array {

        return $this->parameters;

    }

    /**
     * {@inheritDoc}
     *
     * Returns null when the requested parameter is not present in the match result.
     *
     * <code>
     * $result->parameter('id');
     *
     * // 123
     *
     * $result->parameter('unknown');
     *
     * // null
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-empty-string $name <p>
     * Routing parameter name.
     * </p>
     *
     * @return null|scalar Extracted parameter value, or null if not present.
     */
    public function parameter (string $name):null|int|float|string|bool {

        return $this->parameters[$name] ?? null;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $result->hasParameter('id');
     *
     * // true
     *
     * $result->hasParameter('unknown');
     *
     * // false
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-empty-string $name <p>
     * Routing parameter name.
     * </p>
     *
     * @return bool True if the parameter is present, false otherwise.
     */
    public function hasParameter (string $name):bool {

        return isset($this->parameters[$name]);

    }

}