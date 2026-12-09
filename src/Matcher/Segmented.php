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
    PatternMatcher, Pattern, Route, Input, Constraint
};
use FireHub\Routing\Pattern\Segmented as SegmentedPattern;
use FireHub\Routing\Pattern\Segment\ {
    Literal, Parameter, Wildcard
};
use FireHub\Routing\MatchResult;
use FireHub\Runtime;

/**
 * ### Matches segmented routing patterns
 *
 * Evaluates segmented routing patterns against the segmented representation of the supplied routing input.
 *
 * Literal segments are matched through strict textual comparison, parameter segments capture individual input
 * segments, and wildcard segments capture all remaining input segments.
 *
 * Associated constraints validate and convert captured parameter values before they are included in the
 * successful match result.
 *
 * Wildcard segments are combined using the configured segment separator.
 *
 * Matching operates independently of transport-specific normalization, route prioritization, and handler
 * execution.
 * @since 1.0.0
 */
final readonly class Segmented implements PatternMatcher {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param string $separator <p>
     * Separator used to combine captured wildcard segments.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private string $separator
    ) {}

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function supports (Pattern $pattern):bool {

        return $pattern instanceof SegmentedPattern;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
     *
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve the associated routing pattern.
     * @uses \FireHub\Core\Boundary\Routing\Input::segments() To retrieve the segmented input representation.
     * @uses \FireHub\Runtime\Arr\Inspection::count() To determine the number of input segments.
     * @uses \FireHub\Routing\Pattern\Segmented::minimumSegments() To validate the minimum segment count.
     * @uses \FireHub\Routing\Pattern\Segmented::maximumSegments() To validate the maximum segment count.
     * @uses \FireHub\Routing\Pattern\Segmented::segments() To retrieve the routing pattern segments.
     * @uses \FireHub\Routing\Pattern\Segment\Literal::value() To compare literal segment values.
     * @uses \FireHub\Routing\Pattern\Segment\Parameter::name() To retrieve the parameter name.
     * @uses \FireHub\Routing\Pattern\Segment\Parameter::constraint() To retrieve the parameter constraint.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::name() To retrieve the wildcard parameter name.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::constraint() To retrieve the wildcard constraint.
     * @uses \FireHub\Routing\Matcher\Segmented::capture() To validate and convert captured parameter values.
     * @uses \FireHub\Routing\Matcher\Segmented::wildcard() To capture the remaining input segments.
     * @uses \FireHub\Routing\MatchResult::__construct() To create a successful routing match result.
     *
     * @param TRoute $route <p>
     * Routing route to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Routing\MatchResult<TRoute> Result of a successful segmented route match.
     */
    public function match (Route $route, Input $input):?MatchResult {

        $pattern = $route->pattern();

        if (!$pattern instanceof SegmentedPattern)
            return null;

        $segments = $input->segments();

        if ($segments === null)
            return null;

        $segment_count = Runtime\Arr\Inspection::count($segments);
        $maximum_segments = $pattern->maximumSegments();

        if ($segment_count < $pattern->minimumSegments())
            return null;

        if ($maximum_segments !== null && $segment_count > $maximum_segments)
            return null;

        $parameters = [];

        foreach ($pattern->segments() as $index => $segment) {

            if ($segment instanceof Literal) {

                if ($segment->value() !== $segments[$index]) // @phpstan-ignore offsetAccess.notFound
                    return null;

                continue;

            }

            if ($segment instanceof Wildcard) {

                $value = $this->wildcard($segments, $index);

                if ($value === '' && !$segment->allowsEmpty())
                    return null;

            } else {

                $value = $segments[$index]; // @phpstan-ignore offsetAccess.notFound

                if ($value === '')
                    return null;

            }

            $captured = $this->capture(
                $value,
                $segment->constraint()
            );

            if ($captured === null)
                return null;

            $parameters[$segment->name()->value()] = $captured;

        }

        return new MatchResult($route, $parameters);

    }

    /**
     * ### Captures a routing parameter value
     *
     * Returns the original textual value when no constraint is associated with the routing parameter.
     *
     * Constrained values are validated before conversion. A failed constraint produces no captured value.
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Constraint::matches() To validate the captured value.
     * @uses \FireHub\Core\Boundary\Routing\Constraint::convert() To convert the captured value.
     *
     * @param string $value <p>
     * Captured textual parameter value.
     * </p>
     * @param null|\FireHub\Core\Boundary\Routing\Constraint<scalar> $constraint <p>
     * Optional routing parameter constraint.
     * </p>
     *
     * @return null|scalar Captured parameter value, or null if validation fails.
     */
    private function capture (string $value, ?Constraint $constraint):null|int|float|string|bool {

        if ($constraint === null)
            return $value;

        if (!$constraint->matches($value))
            return null;

        return $constraint->convert($value);

    }

    /**
     * ### Captures the remaining input segments
     *
     * Combines all input segments beginning at the specified offset using the configured separator.
     *
     * Returns an empty string when no remaining input segments are available.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Structure::slice() To retrieve the remaining input segments.
     * @uses \FireHub\Runtime\Str\SB\Delimiter::implode() To combine captured input segments.
     *
     * @param list<string> $segments <p>
     * Routing input segments.
     * </p>
     * @param non-negative-int $offset <p>
     * Offset of the first wildcard input segment.
     * </p>
     *
     * @return string Combined wildcard parameter value.
     */
    private function wildcard (array $segments, int $offset):string {

        return Runtime\Str\SB\Delimiter::implode(
            Runtime\Arr\Structure::slice($segments, $offset),
            $this->separator
        );

    }

}