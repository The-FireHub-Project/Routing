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
    CandidateFilter, FilteredMatcher, MultiMatcher, PatternMatcher, SpecificityComparator, Storage, Input, Route,
    MatchResult
};
use FireHub\Routing\Filter\AcceptAll;
use FireHub\Runtime;

/**
 * ### Provides composite route matching
 *
 * Coordinates route candidate retrieval, individual pattern matching strategies, and routing pattern specificity
 * comparison.
 *
 * Each candidate is evaluated using the first matching strategy that supports its associated routing pattern.
 *
 * Successful matches are compared according to their relative pattern specificity.
 *
 * Routes with equivalent pattern specificity are ordered by their structural route signatures to ensure
 * deterministic matching independently of storage iteration order.
 *
 * Composite matching operates independently of transport-specific processing and handler execution.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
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
final readonly class Composite implements MultiMatcher, FilteredMatcher {

    /**
     * ### Registered pattern matching strategies
     * @since 1.0.0
     *
     * @var list<\FireHub\Core\Boundary\Routing\PatternMatcher>
     */
    private array $matchers;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Access::values() To normalize matching strategy indexes.
     *
     * @param \FireHub\Core\Boundary\Routing\Storage<TRoute, \FireHub\Core\Boundary\Routing\Input> $storage <p>
     * Routing candidate storage.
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
        private SpecificityComparator $specificity,
        PatternMatcher ...$matchers
    ) {

        $this->matchers = Runtime\Arr\Access::values($matchers);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchFiltered() To evaluate routing candidates.
     * @uses \FireHub\Routing\Filter\AcceptAll To accept every routing candidate.
     *
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Core\Boundary\Routing\MatchResult<TRoute> Most specific successful routing match.
     */
    public function match (mixed $input):?MatchResult {

        return $this->matchFiltered($input, new AcceptAll);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchAllFiltered() To retrieve successful accepted matches.
     * @uses \FireHub\Routing\Matcher\Composite::isPreferred() To compare successful routing matches.
     */
    public function matchFiltered (Input $input, CandidateFilter $filter):?MatchResult {

        $best = null;

        foreach ($this->matchAllFiltered($input, $filter) as $result)
            if ($best === null || $this->isPreferred($result, $best))
                $best = $result;

        return $best;

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Matcher\Composite::matchAllFiltered() To retrieve successful routing matches.
     * @uses \FireHub\Routing\Filter\AcceptAll To accept every routing candidate.
     */
    public function matchAll (mixed $input):iterable {

        return $this->matchAllFiltered($input, new AcceptAll);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Storage::candidates() To retrieve potential routing candidates.
     * @uses \FireHub\Core\Boundary\Routing\CandidateFilter::accepts() To determine candidate eligibility.
     * @uses \FireHub\Routing\Matcher\Composite::evaluate() To evaluate accepted routing candidates.
     */
    public function matchAllFiltered (Input $input, CandidateFilter $filter):iterable {

        foreach ($this->storage->candidates($input) as $route) {

            if (!$filter->accepts($route, $input))
                continue;

            $result = $this->evaluate($route, $input);

            if ($result !== null)
                yield $result;

        }

    }

    /**
     * ### Evaluates an individual routing candidate
     *
     * Delegates route evaluation to the first registered matching strategy that supports the associated
     * routing pattern.
     *
     * Returns null when no matching strategy supports the routing pattern or when the selected strategy
     * does not produce a successful match.
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve the associated routing pattern.
     * @uses \FireHub\Core\Boundary\Routing\PatternMatcher::supports() To identify a compatible matching strategy.
     * @uses \FireHub\Core\Boundary\Routing\PatternMatcher::match() To evaluate the routing candidate.
     *
     * @param TRoute $route <p>
     * Routing candidate to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Core\Boundary\Routing\MatchResult<TRoute> Result of a successful candidate match.
     */
    private function evaluate (Route $route, Input $input):?MatchResult {

        $pattern = $route->pattern();

        foreach ($this->matchers as $matcher)
            if ($matcher->supports($pattern))
                return $matcher->match($route, $input);

        return null;

    }

    /**
     * ### Checks whether a routing match is preferred
     *
     * Compares the specificity of the routing patterns associated with two successful matches.
     *
     * When pattern specificity is equivalent, the lexicographically smaller structural route signature
     * takes precedence.
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\MatchResult::route() To retrieve matched routes.
     * @uses \FireHub\Core\Boundary\Routing\Route::pattern() To retrieve associated routing patterns.
     * @uses \FireHub\Core\Boundary\Routing\Route::signature() To resolve equivalent pattern specificity.
     * @uses \FireHub\Core\Boundary\Routing\SpecificityComparator::compare() To compare routing pattern specificity.
     * @uses \FireHub\Runtime\Str\SB\Compare::lexical() To compare structural route signatures.
     *
     * @param \FireHub\Core\Boundary\Routing\MatchResult<TRoute> $candidate <p>
     * Candidate routing match.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\MatchResult<TRoute> $current <p>
     * Currently preferred routing match.
     * </p>
     *
     * @return bool True if the candidate match is preferred, false otherwise.
     */
    private function isPreferred (MatchResult $candidate, MatchResult $current):bool {

        $candidate_route = $candidate->route();
        $current_route = $current->route();

        $comparison = $this->specificity->compare(
            $candidate_route->pattern(),
            $current_route->pattern()
        );

        if ($comparison !== 0)
            return $comparison > 0;

        return Runtime\Str\SB\Compare::lexical(
                $candidate_route->signature(),
                $current_route->signature()
            ) < 0;

    }

}