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

namespace FireHub\Routing\Storage;

use FireHub\Core\Boundary\Routing\ {
    Storage, Route, NamedRoute, NamedRegistry, Route\Name
};
use FireHub\Routing\Exception\ {
    DuplicateRouteException, DuplicateRouteNameException, FrozenStorageException
};

/**
 * ### Provides linear routing storage
 *
 * Stores registered routes in an ordered collection and exposes all registered routes as potential matching candidates.
 *
 * Linear storage preserves route registration order and does not perform input-specific indexing or candidate
 * filtering.
 *
 * Routes with equivalent structural route signatures or identical symbolic names cannot be registered more than once.
 *
 * Named routes are retrieved through sequential traversal of the registered routing collection.
 *
 * The storage may be frozen to prevent further route registration.
 *
 * Linear storage provides a reference implementation suitable for small routing collections and environments where
 * advanced indexing is unnecessary.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
 * @implements \FireHub\Core\Boundary\Routing\Storage<TRoute, mixed>
 * @implements \FireHub\Core\Boundary\Routing\NamedRegistry<TRoute>
 */
final class Linear implements Storage, NamedRegistry {

    /**
     * ### Registered routing routes
     * @since 1.0.0
     *
     * @var list<TRoute>
     */
    private array $routes = [];

    /**
     * ### Frozen storage state
     * @since 1.0.0
     *
     * @var bool
     */
    private bool $frozen = false;

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Storage\Linear::isFrozen() To determine whether registration is allowed.
     * @uses \FireHub\Core\Boundary\Routing\Route::signature() To detect structurally equivalent routes.
     * @uses \FireHub\Core\Boundary\Routing\NamedRoute::name() To retrieve the symbolic route name.
     * @uses \FireHub\Core\Boundary\Routing\Route\Name::value() To compare symbolic route names.
     *
     * @param TRoute $route <p>
     * Routing route to register.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\FrozenStorageException If the storage is frozen.
     * @throws \FireHub\Routing\Exception\DuplicateRouteException If an equivalent route is already registered.
     * @throws \FireHub\Routing\Exception\DuplicateRouteNameException If the route name is already registered.
     *
     * @return void
     */
    public function add (Route $route):void {

        if ($this->isFrozen())
            throw new FrozenStorageException;

        $signature = $route->signature();

        $name = $route instanceof NamedRoute
            ? $route->name()?->value()
            : null;

        foreach ($this->routes as $registered_route) {

            if ($registered_route->signature() === $signature)
                throw new DuplicateRouteException(
                    "A route with signature '$signature' is already registered."
                );

            if (
                $name !== null
                && $registered_route instanceof NamedRoute
                && $registered_route->name()?->value() === $name
            )
                throw new DuplicateRouteNameException(
                    "A route with name '$name' is already registered."
                );

        }

        $this->routes[] = $route;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\NamedRoute::name() To retrieve registered route names.
     * @uses \FireHub\Core\Boundary\Routing\Route\Name::value() To compare symbolic route names.
     *
     * @param \FireHub\Core\Boundary\Routing\Route\Name $name <p>
     * Symbolic route name.
     * </p>
     *
     * @return null|TRoute Registered route associated with the specified name.
     */
    public function findByName (Name $name):?Route {

        $value = $name->value();

        foreach ($this->routes as $route)
            if (
                $route instanceof NamedRoute
                && $route->name()?->value() === $value
            )
                return $route;

        return null;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function routes ():iterable {

        return $this->routes;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function candidates (mixed $input):iterable {

        return $this->routes;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function freeze ():self {

        $this->frozen = true;

        return $this;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function isFrozen ():bool {

        return $this->frozen;

    }

}