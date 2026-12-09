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
    Route as RouteContract, Pattern
};
use FireHub\Routing\Route\Name;
use Closure;

/**
 * ### Represents a transport-independent route definition
 *
 * Associates a routing pattern with an executable handler and an optional route name.
 *
 * A route handler may be a closure, a class reference, or a class and method reference.
 *
 * Route definitions are immutable and independent of transport-specific execution, middleware, and response
 * handling.
 *
 * Handler resolution and invocation are the responsibility of the corresponding execution layer.
 *
 * <code>
 * $route = new Route(
 *     new Exact('cache.clear'),
 *     ClearCacheHandler::class,
 *     new Name('cache.clear')
 * );
 * </code>
 *
 * @since 1.0.0
 *
 * @template-covariant TPattern of \FireHub\Core\Boundary\Routing\Pattern
 *
 * @implements \FireHub\Core\Boundary\Routing\Route<TPattern>
 *
 * @phpstan-type RouteHandler (
 *     Closure
 *     | class-string
 *     | array{class-string, non-empty-string}
 * )
 */
final readonly class Route implements RouteContract {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param TPattern $pattern <p>
     * Routing pattern associated with the route.
     * </p>
     * @param RouteHandler $handler <p>
     * Handler associated with the route.
     * </p>
     * @param null|\FireHub\Routing\Route\Name $name <p>
     * Optional route name.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Pattern $pattern,
        private Closure|string|array $handler,
        private ?Name $name = null
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $route = new Route(
     *     new Exact('cache.clear'),
     *     ClearCacheHandler::class
     * );
     *
     * $route->pattern()->value();
     *
     * // 'cache.clear'
     * </code>
     *
     * @since 1.0.0
     *
     * @return TPattern Routing pattern associated with the route.
     */
    public function pattern ():Pattern {

        return $this->pattern;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $route = new Route(
     *     new Exact('cache.clear'),
     *     ClearCacheHandler::class
     * );
     *
     * $route->handler();
     *
     * // ClearCacheHandler::class
     * </code>
     *
     * @since 1.0.0
     *
     * @return RouteHandler Handler associated with the route.
     */
    public function handler ():Closure|string|array {

        return $this->handler;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $route = new Route(
     *     new Exact('cache.clear'),
     *     ClearCacheHandler::class
     * );
     *
     * $route->signature();
     *
     * // 'exact:cache.clear'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Pattern::signature() To retrieve the structural pattern signature.
     */
    public function signature ():string {

        return $this->pattern->signature();

    }

    /**
     * ### Gets the route name
     *
     * Returns the route name when configured, or null for unnamed routes.
     *
     * <code>
     * $route = new Route(
     *     new Exact('cache.clear'),
     *     ClearCacheHandler::class,
     *     new Name('cache.clear')
     * );
     *
     * $route->name()?->value();
     *
     * // 'cache.clear'
     * </code>
     *
     * @since 1.0.0
     *
     * @return null|\FireHub\Routing\Route\Name Route name.
     */
    public function name ():?Name {

        return $this->name;

    }

    /**
     * ### Checks whether the route is named
     *
     * Determines whether the route has an explicitly assigned name.
     * @since 1.0.0
     *
     * @return bool True if the route is named, false otherwise.
     */
    public function isNamed ():bool {

        return $this->name !== null;

    }

}