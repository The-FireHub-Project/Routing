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
    Storage, Route
};
use FireHub\Routing\Exception\ {
    DuplicateRouteException, FrozenStorageException
};

/**
 * ### Provides linear routing storage
 *
 * Stores registered routes in an ordered collection and exposes all registered routes as potential matching candidates.
 *
 * Linear storage preserves route registration order and does not perform input-specific indexing or candidate
 * filtering.
 *
 * Routes with equivalent structural pattern signatures cannot be registered more than once.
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
 */
final class Linear implements Storage {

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
     * Registers the route at the end of the collection while preserving insertion order.
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Storage\Linear::isFrozen() To determine whether registration is allowed.
     * @uses \FireHub\Core\Boundary\Routing\Route::signature() To detect structurally equivalent routes.
     *
     * @param TRoute $route <p>
     * Routing route to register.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\FrozenStorageException If the storage is frozen.
     * @throws \FireHub\Routing\Exception\DuplicateRouteException If an equivalent route is already registered.
     *
     * @return void
     */
    public function add (Route $route):void {

        if ($this->isFrozen())
            throw new FrozenStorageException;

        $signature = $route->signature();

        foreach ($this->routes as $registered_route)
            if ($registered_route->signature() === $signature)
                throw new DuplicateRouteException(
                    "A route with signature '$signature' is already registered."
                );

        $this->routes[] = $route;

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