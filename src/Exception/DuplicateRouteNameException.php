<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.3
 * @package Routing
 */

namespace FireHub\Routing\Exception;

use FireHub\Core\Exception\Runtime\InvalidArgumentException;

/**
 * ### Duplicate routing route name exception
 *
 * Indicates that a route with the same symbolic name has already been registered.
 * @since 1.0.0
 */
final class DuplicateRouteNameException extends InvalidArgumentException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Route name is already registered.';

}