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

namespace FireHub\Routing\Pattern\Segment;

use FireHub\Core\Boundary\Routing\Constraint;
use FireHub\Routing\Route\Parameter\Name;

/**
 * ### Represents a wildcard routing pattern segment
 *
 * Encapsulates an immutable parameter definition used to capture multiple consecutive input segments during
 * the route matching process.
 *
 * A wildcard segment may define a constraint responsible for validating and converting the combined
 * captured value.
 *
 * The combination of captured input segments is determined by the corresponding matching strategy.
 *
 * Wildcard segments may optionally match an empty sequence of input segments.
 *
 * Wildcard segments describe matching criteria without performing matching or parameter extraction.
 *
 * <code>
 * $segment = new Wildcard(
 *     new Name('path')
 * );
 * </code>
 *
 * @since 1.0.0
 *
 * @template-covariant TValue of scalar
 */
final readonly class Wildcard {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\Routing\Route\Parameter\Name $name <p>
     * Routing parameter name.
     * </p>
     * @param null|\FireHub\Core\Boundary\Routing\Constraint<TValue> $constraint <p>
     * Optional constraint used to validate and convert the combined captured value.
     * </p>
     * @param bool $allows_empty <p>
     * Whether the wildcard may match an empty sequence of input segments.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Name $name,
        private ?Constraint $constraint = null,
        private bool $allows_empty = false
    ) {}

    /**
     * ### Gets the wildcard parameter name
     *
     * Returns the validated identifier used to reference the captured wildcard value.
     *
     * <code>
     * $segment = new Wildcard(new Name('path'));
     *
     * $segment->name()->value();
     *
     * // 'path'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\Routing\Route\Parameter\Name Routing parameter name.
     */
    public function name ():Name {

        return $this->name;

    }

    /**
     * ### Gets the wildcard parameter constraint
     *
     * Returns the constraint associated with the wildcard parameter, or null if no constraint is defined.
     * @since 1.0.0
     *
     * @return null|\FireHub\Core\Boundary\Routing\Constraint<TValue> Wildcard parameter constraint.
     */
    public function constraint ():?Constraint {

        return $this->constraint;

    }

    /**
     * ### Checks whether the wildcard parameter is constrained
     *
     * Determines whether the wildcard defines a constraint for validating and converting the combined
     * captured value.
     * @since 1.0.0
     *
     * @return bool True if a constraint is defined, false otherwise.
     */
    public function isConstrained ():bool {

        return $this->constraint !== null;

    }

    /**
     * ### Checks whether the wildcard allows an empty sequence
     *
     * Determines whether the wildcard may match without capturing any input segments.
     *
     * An empty sequence remains subject to the associated constraint when one is defined.
     *
     * <code>
     * $required = new Wildcard(new Name('path'));
     * $optional = new Wildcard(new Name('path'), allows_empty: true);
     *
     * $required->allowsEmpty();
     *
     * // false
     *
     * $optional->allowsEmpty();
     *
     * // true
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if an empty sequence is allowed, false otherwise.
     */
    public function allowsEmpty ():bool {

        return $this->allows_empty;

    }

}