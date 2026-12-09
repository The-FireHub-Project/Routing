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

/**
 * ### Accepts all routing candidates
 *
 * Provides an unrestricted candidate filtering strategy that allows every routing candidate to participate in the
 * pattern matching process.
 *
 * This strategy represents the absence of additional candidate-filtering criteria.
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Routing\CandidateFilter<
 *     \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>,
 *     \FireHub\Core\Boundary\Routing\Input
 * >
 */
final readonly class AcceptAll implements CandidateFilter {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function accepts (Route $route, Input $input):bool {

        return true;

    }

}