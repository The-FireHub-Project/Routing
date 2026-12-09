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

use FireHub\Core\Boundary\Routing\Pattern;
use FireHub\Routing\Pattern\Segment\ {
    Literal, Parameter, Wildcard
};
use FireHub\Routing\Exception\InvalidPatternException;
use FireHub\Runtime;

/**
 * ### Represents a segmented routing pattern
 *
 * Encapsulates an immutable, ordered sequence of literal, parameter, and wildcard segments used to describe
 * routing criteria.
 *
 * Parameter names must be unique throughout the pattern.
 *
 * A wildcard segment may appear only as the final segment of the pattern.
 *
 * Empty patterns are supported and represent routing expressions without segments.
 *
 * Segmented patterns are independent of transport-specific syntax, delimiters, and normalization rules.
 *
 * Segmented patterns describe matching criteria without performing matching or parameter extraction.
 *
 * <code>
 * $pattern = new Segmented(
 *     new Literal('users'),
 *     new Parameter(new Name('id'), new Integer())
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Segmented implements Pattern {

    /**
     * ### Ordered routing pattern segments
     * @since 1.0.0
     *
     * @var list<
     *     \FireHub\Routing\Pattern\Segment\Literal
     *     |\FireHub\Routing\Pattern\Segment\Parameter<scalar>
     *     |\FireHub\Routing\Pattern\Segment\Wildcard<scalar>
     * >
     */
    private array $segments;

    /**
     * ### Named routing parameters
     * @since 1.0.0
     *
     * @var list<non-empty-string>
     */
    private array $parameters;

    /**
     * ### Terminal wildcard segment
     * @since 1.0.0
     *
     * @var null|\FireHub\Routing\Pattern\Segment\Wildcard<scalar>
     */
    private ?Wildcard $wildcard;

    /**
     * ### Minimum number of required input segments
     * @since 1.0.0
     *
     * @var non-negative-int
     */
    private int $minimum_segments;

    /**
     * ### Structural routing pattern signature
     * @since 1.0.0
     *
     * @var non-empty-string
     */
    private string $signature;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Segment\Literal::value() To retrieve literal segment values.
     * @uses \FireHub\Routing\Pattern\Segment\Parameter::name() To retrieve parameter names.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::name() To retrieve wildcard parameter names.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::allowsEmpty() To determine the minimum segment count.
     * @uses \FireHub\Runtime\Arr\Inspection::inArray() To detect duplicate parameter names.
     * @uses \FireHub\Runtime\Arr\Access::values() To remove the keys from the array.
     * @uses \FireHub\Runtime\Str\SB\Inspection::length() To calculate the length of literal segment values.
     * @uses \FireHub\Runtime\Str\SB\Inspection::count() To count the number of segments.
     *
     * @param \FireHub\Routing\Pattern\Segment\Literal|\FireHub\Routing\Pattern\Segment\Parameter<scalar>|\FireHub\Routing\Pattern\Segment\Wildcard<scalar> ...$segments <p>
     * Ordered routing pattern segments.
     * </p>
     *
     * @throws \FireHub\Routing\Exception\InvalidPatternException If the pattern contains duplicate parameter
     * names or a non-terminal wildcard segment.
     *
     * @return void
     */
    public function __construct (Literal|Parameter|Wildcard ...$segments) {

        $segments = Runtime\Arr\Access::values($segments);
        $parameters = [];
        $wildcard = null;
        $minimum_segments = Runtime\Arr\Inspection::count($segments);
        $signature = 'segmented:';

        foreach ($segments as $index => $segment) {

            if ($segment instanceof Literal) {

                $value = $segment->value();

                $signature .= 'L' . Runtime\Str\SB\Inspection::length($value) . ':' . $value;

                continue;

            }

            $name = $segment->name()->value();

            if (Runtime\Arr\Inspection::inArray($parameters, $name))
                throw new InvalidPatternException(
                    "Duplicate routing parameter '$name'."
                );

            $parameters[] = $name;

            if ($segment instanceof Wildcard) {

                if ($index !== Runtime\Arr\Inspection::count($segments) - 1)
                    throw new InvalidPatternException(
                        'Wildcard routing segment must be the final pattern segment.'
                    );

                $wildcard = $segment;

                if ($segment->allowsEmpty()) {

                    --$minimum_segments;

                    $signature .= 'W0;';

                } else $signature .= 'W1;';

            } else $signature .= 'P;';

        }

        $this->segments = $segments;
        $this->parameters = $parameters;
        $this->wildcard = $wildcard;
        /** @var non-negative-int $minimum_segments */
        $this->minimum_segments = $minimum_segments;
        $this->signature = $signature;

    }

    /**
     * ### Gets the routing pattern segments
     *
     * Returns all pattern segments in their original declaration order.
     * @since 1.0.0
     *
     * @return list<
     *     \FireHub\Routing\Pattern\Segment\Literal
     *     |\FireHub\Routing\Pattern\Segment\Parameter<scalar>
     *     |\FireHub\Routing\Pattern\Segment\Wildcard<scalar>
     * > Ordered routing pattern segments.
     */
    public function segments ():array {

        return $this->segments;

    }

    /**
     * ### Gets the named routing parameters
     *
     * Returns the names of all parameter and wildcard segments in their declaration order.
     * @since 1.0.0
     *
     * @return list<non-empty-string> Named routing parameter identifiers.
     */
    public function parameters ():array {

        return $this->parameters;

    }

    /**
     * ### Gets the terminal wildcard segment
     *
     * Returns the wildcard segment associated with the pattern, or null if no wildcard is defined.
     * @since 1.0.0
     *
     * @return null|\FireHub\Routing\Pattern\Segment\Wildcard<scalar> Terminal wildcard segment.
     */
    public function wildcard ():?Wildcard {

        return $this->wildcard;

    }

    /**
     * ### Checks whether the routing pattern contains a wildcard
     *
     * Determines whether the pattern contains a variable-length terminal segment.
     * @since 1.0.0
     *
     * @return bool True if the pattern contains a wildcard segment, false otherwise.
     */
    public function hasWildcard ():bool {

        return $this->wildcard !== null;

    }

    /**
     * ### Checks whether the routing pattern is dynamic
     *
     * Determines whether the pattern contains at least one parameter or wildcard segment.
     * @since 1.0.0
     *
     * @return bool True if the pattern contains dynamic segments, false otherwise.
     */
    public function isDynamic ():bool {

        return $this->parameters !== [];

    }

    /**
     * ### Checks whether the routing pattern is empty
     *
     * Determines whether the pattern contains no segments.
     * @since 1.0.0
     *
     * @return bool True if the pattern contains no segments, false otherwise.
     */
    public function isEmpty ():bool {

        return $this->segments === [];

    }

    /**
     * ### Gets the number of routing pattern segments
     *
     * Returns the number of declared segments regardless of their matching behavior.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::count() To count the number of segments.
     *
     * @return non-negative-int Number of declared routing pattern segments.
     */
    public function segmentCount ():int {

        return Runtime\Arr\Inspection::count($this->segments);

    }

    /**
     * ### Gets the minimum number of required input segments
     *
     * Returns the minimum number of input segments required by the pattern structure.
     *
     * An optional terminal wildcard does not contribute to the minimum segment count.
     *
     * Individual constraints may impose additional matching requirements.
     * @since 1.0.0
     *
     * @return non-negative-int Minimum number of required input segments.
     */
    public function minimumSegments ():int {

        return $this->minimum_segments;

    }

    /**
     * ### Gets the maximum number of allowed input segments
     *
     * Returns the maximum number of input segments allowed by the pattern structure.
     *
     * Patterns containing a wildcard have no structural upper segment limit.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::count() To count the number of segments.
     *
     * @return null|non-negative-int Maximum number of allowed input segments, or null if unlimited.
     */
    public function maximumSegments ():?int {

        return $this->wildcard !== null
            ? null
            : Runtime\Arr\Inspection::count($this->segments);

    }

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    public function signature ():string {

        return $this->signature;

    }

}