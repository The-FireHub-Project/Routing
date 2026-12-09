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

namespace FireHub\Routing\Pattern;

use FireHub\Core\Boundary\Routing\ {
    Pattern, SpecificityComparator
};
use FireHub\Routing\Pattern\Segment\ {
    Literal, Parameter, Wildcard
};
use FireHub\Routing\Pattern\Specificity\Weight;
use FireHub\Runtime;

/**
 * ### Compares routing pattern specificity
 *
 * Determines relative routing pattern specificity through lexicographical comparison of structural specificity weights.
 *
 * Exact patterns take precedence over segmented patterns.
 *
 * Literal segments take precedence over constrained parameters, unconstrained parameters, constrained wildcards, and
 * unconstrained wildcards.
 *
 * When corresponding segment weights are equivalent, patterns without wildcard segments take precedence over
 * patterns containing wildcard segments.
 *
 * Unrecognized routing pattern implementations receive the lowest specificity.
 * @since 1.0.0
 */
final readonly class Specificity implements SpecificityComparator {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Specificity::weights() To determine pattern specificity weights.
     * @uses \FireHub\Runtime\Arr\Inspection::count() To determine specificity sequence lengths.
     *
     * @param \FireHub\Core\Boundary\Routing\Pattern $first <p>
     * First routing pattern.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Pattern $second <p>
     * Second routing pattern.
     * </p>
     *
     * @return int Relative routing pattern specificity.
     */
    public function compare (Pattern $first, Pattern $second):int {

        $first_weights = $this->weights($first);
        $second_weights = $this->weights($second);

        $first_count = Runtime\Arr\Inspection::count($first_weights);
        $second_count = Runtime\Arr\Inspection::count($second_weights);

        for (
            $index = 0;
            $index < $first_count && $index < $second_count;
            ++$index
        ) {

            $comparison = $first_weights[$index]->value // @phpstan-ignore offsetAccess.notFound
                <=> $second_weights[$index]->value; // @phpstan-ignore offsetAccess.notFound

            if ($comparison !== 0)
                return $comparison;

        }

        return $second_count <=> $first_count;

    }

    /**
     * ### Gets routing pattern specificity weights
     *
     * Represents the structural specificity of a routing pattern as an ordered sequence of weights.
     *
     * Exact patterns receive the highest specificity weight, while segmented patterns receive an individual
     * specificity weight for each routing pattern segment followed by a terminal weight.
     *
     * Unrecognized patterns receive the lowest specificity weight.
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Segmented::segments() To retrieve routing pattern segments.
     * @uses \FireHub\Routing\Pattern\Specificity::weight() To determine individual segment specificity.
     *
     * @param \FireHub\Core\Boundary\Routing\Pattern $pattern <p>
     * Routing pattern.
     * </p>
     *
     * @return non-empty-list<\FireHub\Routing\Pattern\Specificity\Weight> Pattern specificity weights.
     */
    private function weights (Pattern $pattern):array {

        if ($pattern instanceof Exact)
            return [Weight::Exact];

        if (!$pattern instanceof Segmented)
            return [Weight::Unknown];

        $weights = [];

        foreach ($pattern->segments() as $segment)
            $weights[] = $this->weight($segment);

        $weights[] = Weight::Terminal;

        return $weights;

    }

    /**
     * ### Gets routing pattern segment specificity
     *
     * Determines the specificity weight associated with an individual routing pattern segment.
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Segment\Parameter::isConstrained() To determine parameter specificity.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::isConstrained() To determine wildcard specificity.
     *
     * @param \FireHub\Routing\Pattern\Segment\Literal|\FireHub\Routing\Pattern\Segment\Parameter<scalar>|\FireHub\Routing\Pattern\Segment\Wildcard<scalar> $segment <p>
     * Routing pattern segment.
     * </p>
     *
     * @return \FireHub\Routing\Pattern\Specificity\Weight Segment specificity weight.
     */
    private function weight (Literal|Parameter|Wildcard $segment):Weight {

        return match (true) {
            $segment instanceof Literal => Weight::Literal,
            $segment instanceof Parameter => $segment->isConstrained()
                ? Weight::ConstrainedParameter
                : Weight::Parameter,
            default => $segment->isConstrained()
                ? Weight::ConstrainedWildcard
                : Weight::Wildcard
        };

    }

}