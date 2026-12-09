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
 * ### Represents a named routing pattern segment
 *
 * Encapsulates an immutable parameter definition used to capture an individual input segment during the
 * route matching process.
 *
 * Each parameter has a validated name and may define a constraint responsible for validating and converting
 * the captured value.
 *
 * Parameters without a constraint preserve their captured values as strings.
 *
 * Parameter segments describe matching criteria without performing matching or parameter extraction.
 *
 * <code>
 * $segment = new Parameter(
 *     new Name('id'),
 *     new Integer()
 * );
 * </code>
 *
 * @since 1.0.0
 *
 * @template-covariant TValue of scalar
 */
final readonly class Parameter {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\Routing\Route\Parameter\Name $name <p>
     * Routing parameter name.
     * </p>
     * @param null|\FireHub\Core\Boundary\Routing\Constraint<TValue> $constraint <p>
     * Optional constraint used to validate and convert the captured parameter value.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Name $name,
        private ?Constraint $constraint = null
    ) {}

    /**
     * ### Gets the routing parameter name
     *
     * Returns the validated identifier used to reference the captured parameter value.
     *
     * <code>
     * $segment = new Parameter(new Name('id'));
     *
     * $segment->name()->value();
     *
     * // 'id'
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
     * ### Gets the routing parameter constraint
     *
     * Returns the constraint associated with the parameter, or null if no constraint is defined.
     *
     * @since 1.0.0
     *
     * @return null|\FireHub\Core\Boundary\Routing\Constraint<TValue> Routing parameter constraint.
     */
    public function constraint ():?Constraint {

        return $this->constraint;

    }

    /**
     * ### Checks whether the routing parameter is constrained
     *
     * Determines whether the parameter defines a constraint for validating and converting captured values.
     *
     * <code>
     * $unconstrained = new Parameter(new Name('name'));
     * $constrained = new Parameter(new Name('id'), new Integer());
     *
     * $unconstrained->isConstrained();
     *
     * // false
     *
     * $constrained->isConstrained();
     *
     * // true
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if a constraint is defined, false otherwise.
     */
    public function isConstrained ():bool {

        return $this->constraint !== null;

    }

}