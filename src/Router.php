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

use FireHub\Core\Boundary\Routing as RoutingContract;
use FireHub\Core\Boundary\Routing\ {
    Route\Name,
    CandidateFilter, FilteredMatcher, Input, MatchResult, MultiMatcher, NamedRegistry, PatternMatcher, Route,
    SpecificityComparator, Storage
};
use FireHub\Core\Boundary\Capability\Freezable;
use FireHub\Routing\Matcher\Composite;

/**
 * ### Provides a transport-independent routing engine
 *
 * Coordinates route registration, candidate storage, pattern matching, and route specificity comparison.
 *
 * Registered routes are stored using the supplied storage strategy and evaluated through the configured pattern
 * matching strategies.
 *
 * Route registration and matching share the same storage instance to ensure consistent access to the registered
 * routing collection.
 *
 * Named route lookup is available when the underlying storage supports named route registration.
 *
 * The routing engine may be frozen to prevent further route registration while preserving matching capabilities.
 *
 * Routing operates independently of transport-specific processing and handler execution.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
 * @implements \FireHub\Core\Boundary\Routing<
 *     TRoute,
 *     \FireHub\Core\Boundary\Routing\Input,
 *     \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 * >
 * @implements \FireHub\Core\Boundary\Routing\MultiMatcher<
 *     \FireHub\Core\Boundary\Routing\Input,
 *     \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 * >
 * @implements \FireHub\Core\Boundary\Routing\FilteredMatcher<
 *     TRoute,
 *     \FireHub\Core\Boundary\Routing\Input,
 *     \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 * >
 */
final readonly class Router implements RoutingContract, MultiMatcher, FilteredMatcher, Freezable {

    /**
     * ### Composite routing matcher
     * @since 1.0.0
     *
     * @var \FireHub\Routing\Matcher\Composite<TRoute>
     */
    private Composite $matcher;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\Routing\Storage<TRoute, \FireHub\Core\Boundary\Routing\Input> $storage <p>
     * Routing storage strategy.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\SpecificityComparator $specificity <p>
     * Routing pattern specificity comparison strategy.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\PatternMatcher ...$matchers <p>
     * Supported pattern matching strategies in evaluation order.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Storage $storage,
        SpecificityComparator $specificity,
        PatternMatcher ...$matchers
    ) {

        $this->matcher = new Composite(
            $storage,
            $specificity,
            ...$matchers
        );

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Storage::add() To register the routing route.
     *
     * @param TRoute $route <p>
     * Routing route to register.
     * </p>
     */
    public function add (Route $route):void {

        $this->storage->add($route);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Storage::routes() To retrieve registered routes.
     *
     * @return iterable<TRoute> Registered routing routes.
     */
    public function routes ():iterable {

        return $this->storage->routes();

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::match() To identify the most specific matching route.
     *
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Core\Boundary\Routing\MatchResult<TRoute> Result of a successful routing match.
     */
    public function match (mixed $input):?MatchResult {

        return $this->matcher->match($input);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchFiltered() To identify the most specific accepted route.
     */
    public function matchFiltered (Input $input, CandidateFilter $filter):?MatchResult {

        return $this->matcher->matchFiltered($input, $filter);

    }

    /**
     * @inheritDoc
     * .
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchAll() To retrieve successful routing matches.
     */
    public function matchAll (mixed $input):iterable {

        return $this->matcher->matchAll($input);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchAllFiltered() To retrieve successful accepted matches.
     */
    public function matchAllFiltered (Input $input, CandidateFilter $filter):iterable {

        return $this->matcher->matchAllFiltered($input, $filter);

    }

    /**
     * ### Finds a registered route by name
     *
     * Delegates named route lookup to the configured storage strategy when named route registration is supported.
     *
     * Returns null when named route registration is unsupported or no route is associated with the supplied name.
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\NamedRegistry::findByName() To retrieve the named route.
     *
     * @param \FireHub\Core\Boundary\Routing\Route\Name $name <p>
     * Symbolic route name.
     * </p>
     *
     * @return null|TRoute Registered route associated with the specified name.
     */
    public function findByName (Name $name):?Route {

        if (!$this->storage instanceof NamedRegistry)
            return null;

        /** @var null|TRoute */
        return $this->storage->findByName($name);

    }

    /**
     * ### Checks whether named route registration is supported
     *
     * Determines whether the configured routing storage supports named route registration and lookup.
     * @since 1.0.0
     *
     * @return bool True if named route registration is supported, false otherwise.
     */
    public function supportsNamedRoutes ():bool {

        return $this->storage instanceof NamedRegistry;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Storage::freeze() To freeze the routing storage.
     */
    public function freeze ():self {

        $this->storage->freeze();

        return $this;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Storage::isFrozen() To retrieve the frozen storage state.
     */
    public function isFrozen ():bool {

        return $this->storage->isFrozen();

    }

}