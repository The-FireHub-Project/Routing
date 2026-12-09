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

namespace FireHub\Routing\Filter;

use FireHub\Core\Boundary\Routing\ {
    CandidateFilter, Route, Input
};
use FireHub\Runtime;

/**
 * ### Combines routing candidate filtering strategies
 *
 * Evaluates multiple candidate filtering strategies using logical conjunction.
 *
 * A routing candidate is accepted only when every associated filtering strategy accepts the supplied route and
 * routing input.
 *
 * Evaluation terminates immediately when a filtering strategy rejects the candidate.
 *
 * An empty filtering collection accepts every routing candidate.
 * @since 1.0.0
 *
 * @template-contravariant TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 * @template-contravariant TInput of \FireHub\Core\Boundary\Routing\Input
 *
 * @implements \FireHub\Core\Boundary\Routing\CandidateFilter<TRoute, TInput>
 */
final readonly class Composite implements CandidateFilter {

    /**
     * ### Registered candidate filtering strategies
     * @since 1.0.0
     *
     * @var list<\FireHub\Core\Boundary\Routing\CandidateFilter<TRoute, TInput>>
     */
    private array $filters;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Access::values() To normalize filtering strategy indexes.
     *
     * @param \FireHub\Core\Boundary\Routing\CandidateFilter<TRoute, TInput> ...$filters <p>
     * Candidate filtering strategies in evaluation order.
     * </p>
     *
     * @return void
     */
    public function __construct (CandidateFilter ...$filters) {

        $this->filters = Runtime\Arr\Access::values($filters);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\Routing\CandidateFilter::accepts() To evaluate individual filtering criteria.
     *
     * @param TRoute $route <p>
     * Routing candidate to evaluate.
     * </p>
     * @param TInput $input <p>
     * Routing input associated with the candidate evaluation.
     * </p>
     *
     * @return bool True if every filtering strategy accepts the routing candidate, false otherwise.
     */
    public function accepts (Route $route, Input $input):bool {

        foreach ($this->filters as $filter)
            if (!$filter->accepts($route, $input))
                return false;

        return true;

    }

}