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

namespace FireHub\Routing\Storage;

use FireHub\Core\Boundary\Routing\ {
    Storage, Route, NamedRoute, NamedRegistry, Input, Route\Name
};
use FireHub\Foundation\DataStructure\ {
    Factory\MapFactory, Map as MapDS
};
use FireHub\Routing\Pattern\ {
    Exact, Segmented
};
use FireHub\Routing\Exception\ {
    DuplicateRouteException, DuplicateRouteNameException, FrozenStorageException
};
use FireHub\Runtime;

/**
 * ### Provides map-based routing storage
 *
 * Stores registered routes using Foundation Map data structures and maintains specialized indexes for efficient
 * route candidate selection.
 *
 * Exact patterns are indexed by their textual values, static segmented patterns by their structural signatures,
 * dynamic patterns by their segment counts, and wildcard patterns by their minimum required segment counts.
 *
 * Unrecognized pattern implementations are maintained in a fallback collection.
 *
 * Route registration rejects duplicate route signatures and duplicate symbolic route names.
 *
 * Candidate selection is independent of transport-specific routing characteristics and does not perform actual
 * pattern matching or parameter validation.
 *
 * The storage may be frozen to prevent further route registration.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
 * @implements \FireHub\Core\Boundary\Routing\Storage<TRoute, \FireHub\Core\Boundary\Routing\Input>
 * @implements \FireHub\Core\Boundary\Routing\NamedRegistry<TRoute>
 */
final class Map implements Storage, NamedRegistry {

    /**
     * ### Storage freeze state
     * @since 1.0.0
     */
    private bool $frozen = false;

    /**
     * ### Registered route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<string, TRoute>
     */
    private MapDS $routes;

    /**
     * ### Exact route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<string, list<TRoute>>
     */
    private MapDS $exact_routes;

    /**
     * ### Static segmented route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<string, list<TRoute>>
     */
    private MapDS $static_routes;

    /**
     * ### Dynamic segmented route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<int, list<TRoute>>
     */
    private MapDS $dynamic_routes;

    /**
     * ### Wildcard route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<int, list<TRoute>>
     */
    private MapDS $wildcard_routes;

    /**
     * ### Named route index
     * @since 1.0.0
     *
     * @var \FireHub\Foundation\DataStructure\Map<string, TRoute>
     */
    private MapDS $named_routes;

    /**
     * ### Unrecognized routing pattern collection
     * @since 1.0.0
     *
     * @var list<TRoute>
     */
    private array $fallback_routes = [];

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Foundation\DataStructure\Factory\MapFactory::arr() To initialize the route indexes.
     *
     * @return void
     */
    public function __construct () {

        $map_factory = new MapFactory;
        $routes = $map_factory->arr([]);
        $exact = $map_factory->arr([]);
        $static = $map_factory->arr([]);
        $dynamic = $map_factory->arr([]);
        $wildcard = $map_factory->arr([]);
        $named = $map_factory->arr([]);

        $this->routes = $routes;
        $this->exact_routes = $exact;
        $this->static_routes = $static;
        $this->dynamic_routes = $dynamic;
        $this->wildcard_routes = $wildcard;
        $this->named_routes = $named;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Route::signature() To identify equivalent routes.
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve the routing pattern.
     * @uses \FireHub\Core\Boundary\Routing\NamedRoute::name() To retrieve the symbolic route name.
     * @uses \FireHub\Core\Boundary\Routing\Route\Name::value() To retrieve the route name value.
     * @uses \FireHub\Foundation\DataStructure\Map::get() To detect duplicate route signatures and names.
     * @uses \FireHub\Foundation\DataStructure\Map::set() To register route signatures and names.
     * @uses \FireHub\Routing\Storage\Map::index() To register the route in a pattern-specific index.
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

        if ($this->frozen)
            throw new FrozenStorageException;

        $signature = 'route:' . $route->signature();

        if ($this->routes->get($signature)->isSome())
            throw new DuplicateRouteException;

        $name = $route instanceof NamedRoute
            ? $route->name()
            : null;

        $name_key = $name !== null
            ? 'name:' . $name->value()
            : null;

        if ($name_key !== null && $this->named_routes->get($name_key)->isSome())
            throw new DuplicateRouteNameException;

        $this->index($route);

        $this->routes->set($signature, $route);

        if ($name_key !== null)
            $this->named_routes->set($name_key, $route);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Input::value() To retrieve the textual input representation.
     * @uses \FireHub\Core\Boundary\Routing\Input::segments() To retrieve the segmented input representation.
     * @uses \FireHub\Runtime\Arr\Inspection::count() To determine the number of input segments.
     * @uses \FireHub\Routing\Storage\Map::bucket() To retrieve indexed route candidates.
     * @uses \FireHub\Routing\Storage\Map::staticSignature() To identify static segmented candidates.
     *
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input.
     * </p>
     *
     * @return iterable<TRoute> Potential matching routes.
     */
    public function candidates (mixed $input):iterable {

        yield from $this->bucket(
            $this->exact_routes,
            'value:' . $input->value()
        );

        $segments = $input->segments();

        if ($segments !== null) {

            yield from $this->bucket(
                $this->static_routes,
                $this->staticSignature($segments)
            );

            $segment_count = Runtime\Arr\Inspection::count($segments);

            yield from $this->bucket(
                $this->dynamic_routes,
                $segment_count
            );

            foreach ($this->wildcard_routes as $minimum_segments => $routes)
                if ($segment_count >= $minimum_segments)
                    yield from $routes;

        }

        yield from $this->fallback_routes;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Route\Name::value() To retrieve the symbolic name value.
     * @uses \FireHub\Foundation\DataStructure\Map::get() To retrieve the named route.
     *
     * @param \FireHub\Core\Boundary\Routing\Route\Name $name <p>
     * Symbolic route name.
     * </p>
     *
     * @return null|TRoute Registered route associated with the specified name.
     */
    public function findByName (Name $name):?Route {

        $route = $this->named_routes->get(
            'name:' . $name->value()
        );

        /** @var null|TRoute */
        return $route->isSome()
            ? $route->value()
            : null;

    }

    /**
     *
     * @inheritDoc
     * @since 1.0.0
     *
     * @return iterable<TRoute> Registered routing routes.
     */
    public function routes ():iterable {

        foreach ($this->routes as $route)
            yield $route;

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

    /**
     * ### Indexes a registered route
     *
     * Selects the appropriate route index according to the associated routing pattern.
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve the routing pattern.
     * @uses \FireHub\Routing\Pattern\Exact::value() To identify exact routes.
     * @uses \FireHub\Routing\Pattern\Segmented::hasWildcard() To identify wildcard routes.
     * @uses \FireHub\Routing\Pattern\Segmented::isDynamic() To identify dynamic routes.
     * @uses \FireHub\Routing\Pattern\Segmented::minimumSegments() To index wildcard routes.
     * @uses \FireHub\Routing\Pattern\Segmented::segmentCount() To index dynamic routes.
     * @uses \FireHub\Routing\Pattern\Segmented::signature() To index static segmented routes.
     * @uses \FireHub\Routing\Storage\Map::append() To append the route to an index bucket.
     *
     * @param TRoute $route <p>
     * Routing route to index.
     * </p>
     *
     * @return void
     */
    private function index (Route $route):void {

        $pattern = $route->pattern();

        if ($pattern instanceof Exact) {

            $this->append(
                $this->exact_routes,
                'value:' . $pattern->value(),
                $route
            );

            return;

        }

        if ($pattern instanceof Segmented) {

            if ($pattern->hasWildcard())
                $this->append(
                    $this->wildcard_routes,
                    $pattern->minimumSegments(),
                    $route
                );
            elseif ($pattern->isDynamic())
                $this->append(
                    $this->dynamic_routes,
                    $pattern->segmentCount(),
                    $route
                );
            else
                $this->append(
                    $this->static_routes,
                    $pattern->signature(),
                    $route
                );

            return;

        }

        $this->fallback_routes[] = $route;

    }

    /**
     * ### Appends a route to an index bucket
     *
     * Creates a new route bucket when no corresponding index entry exists.
     * @since 1.0.0
     *
     * @template TKey of int|string
     *
     * @uses \FireHub\Foundation\DataStructure\Map::set() To update the route index.
     * @uses \FireHub\Routing\Storage\Map::bucket() To retrieve the existing route bucket.
     *
     * @param \FireHub\Foundation\DataStructure\Map<TKey, list<TRoute>> $index <p>
     * Route index.
     * </p>
     * @param TKey $key <p>
     * Route index key.
     * </p>
     * @param TRoute $route <p>
     * Routing route to append.
     * </p>
     *
     * @return void
     */
    private function append (MapDS $index, int|string $key, Route $route):void {

        $routes = $this->bucket($index, $key);

        $routes[] = $route;

        $index->set($key, $routes);

    }

    /**
     * ### Gets a route index bucket
     *
     * Returns an empty collection when no corresponding index entry exists.
     * @since 1.0.0
     *
     * @template TKey of int|string
     *
     * @uses \FireHub\Foundation\DataStructure\Map::get() To retrieve the route index entry.
     *
     * @param \FireHub\Foundation\DataStructure\Map<TKey, list<TRoute>> $index <p>
     * Route index.
     * </p>
     * @param TKey $key <p>
     * Route index key.
     * </p>
     *
     * @return list<TRoute> Indexed routing routes.
     */
    private function bucket (MapDS $index, int|string $key):array {

        $routes = $index->get($key);

        /** @var list<TRoute> */
        return $routes->isSome()
            ? $routes->value()
            : [];

    }

    /**
     * ### Builds a static segmented pattern signature
     *
     * Encodes input segments using the structural signature format of literal segmented patterns.
     * @since 1.0.0
     *
     * @param list<string> $segments <p>
     * Routing input segments.
     * </p>
     *
     * @return non-empty-string Static segmented pattern signature.
     */
    private function staticSignature (array $segments):string {

        $signature = 'segmented:';

        foreach ($segments as $segment)
            $signature .= 'L' . strlen($segment) . ':' . $segment;

        return $signature;

    }

}