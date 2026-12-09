<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.1
 * @package Routing
 */

namespace FireHub\Routing\Pattern\Specificity;

/**
 * ### Defines routing pattern specificity weights
 *
 * Represents the relative specificity of supported routing patterns and their individual segments.
 *
 * Higher weights represent more specific matching criteria.
 * @since 1.0.0
 */
enum Weight:int {

    /**
     * ### Unrecognized routing pattern
     * @since 1.0.0
     */
    case Unknown = 0;

    /**
     * ### Unconstrained wildcard segment
     * @since 1.0.0
     */
    case Wildcard = 1;

    /**
     * ### Constrained wildcard segment
     * @since 1.0.0
     */
    case ConstrainedWildcard = 2;

    /**
     * ### Unconstrained parameter segment
     * @since 1.0.0
     */
    case Parameter = 3;

    /**
     * ### Constrained parameter segment
     * @since 1.0.0
     */
    case ConstrainedParameter = 4;

    /**
     * ### Literal segment
     * @since 1.0.0
     */
    case Literal = 5;

    /**
     * ### Completed segmented routing pattern
     * @since 1.0.0
     */
    case Terminal = 6;

    /**
     * ### Exact routing pattern
     * @since 1.0.0
     */
    case Exact = 7;

}