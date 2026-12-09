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

namespace FireHub\Routing\Matcher;

use FireHub\Core\Boundary\Routing\ {
    PatternMatcher, Pattern, Route, Input
};
use FireHub\Routing\Pattern\Exact as ExactPattern;
use FireHub\Routing\MatchResult;

/**
 * ### Matches exact routing patterns
 *
 * Evaluates exact routing patterns through strict comparison of their textual values against the supplied
 * routing input.
 *
 * Exact matching is case-sensitive and does not perform normalization, segmentation, parameter extraction,
 * or parameter conversion.
 *
 * Successful matches contain the original routing route without extracted parameters.
 *
 * <code>
 * $matcher = new Exact();
 *
 * $result = $matcher->match($route, $input);
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Exact implements PatternMatcher {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $matcher = new Exact();
     *
     * $matcher->supports(new ExactPattern('cache.clear'));
     *
     * // true
     * </code>
     *
     * @since 1.0.0
     */
    public function supports (Pattern $pattern):bool {

        return $pattern instanceof ExactPattern;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
     *
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve the associated routing pattern.
     * @uses \FireHub\Routing\Pattern\Exact::value() To retrieve the exact pattern value.
     * @uses \FireHub\Core\Boundary\Routing\Input::value() To retrieve the routing input value.
     * @uses \FireHub\Routing\MatchResult::__construct() To create a successful routing match result.
     *
     * @param TRoute $route <p>
     * Routing route to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Routing\MatchResult<TRoute> Result of a successful exact route match.
     */
    public function match (Route $route, Input $input):?MatchResult {

        $pattern = $route->pattern();

        if (!$pattern instanceof ExactPattern)
            return null;

        if ($pattern->value() !== $input->value())
            return null;

        return new MatchResult($route);

    }

}