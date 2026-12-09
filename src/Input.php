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

use FireHub\Core\Boundary\Routing\Input as InputContract;
use FireHub\Runtime;

/**
 * ### Represents a transport-independent routing input
 *
 * Encapsulates a complete textual input value and its optional segmented representation.
 *
 * Both representations are provided by the caller and preserved without additional normalization or
 * transformation.
 *
 * Routing inputs are immutable and may be shared between route storage and matching components during
 * a routing operation.
 *
 * <code>
 * $input = new Input(
 *     '/users/123',
 *     ['users', '123']
 * );
 *
 * $input->value();
 * $input->segments();
 * $input->isSegmented();
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Input implements InputContract {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param string $value <p>
     * Complete textual representation of the routing input.
     * </p>
     * @param null|list<string> $segments <p>
     * Optional segmented representation of the routing input.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private string $value,
        private ?array $segments = null
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $input = new Input('/users/123', ['users', '123']);
     *
     * $input->value();
     *
     * // '/users/123'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $input = new Input('/users/123', ['users', '123']);
     *
     * $input->segments();
     *
     * // ['users', '123']
     * </code>
     *
     * @since 1.0.0
     */
    public function segments ():?array {

        return $this->segments;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $input = new Input('/users/123', ['users', '123']);
     *
     * $input->isSegmented();
     *
     * // true
     * </code>
     *
     * @since 1.0.0
     */
    public function isSegmented ():bool {

        return $this->segments !== null;

    }

    /**
     * ### Gets the number of input segments
     *
     * Returns the number of segments in the segmented representation, or null when segmentation is
     * unavailable.
     *
     * <code>
     * $input = new Input('/users/123', ['users', '123']);
     *
     * $input->segmentCount();
     *
     * // 2
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::count() To determine the number of input segments.
     *
     * @return null|non-negative-int Number of input segments.
     */
    public function segmentCount ():?int {

        return $this->segments !== null
            ? Runtime\Arr\Inspection::count($this->segments)
            : null;

    }

}