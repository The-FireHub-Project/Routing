<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.0
 * @package Routing
 */

namespace FireHub\Routing\Pattern;

use FireHub\Routing\Pattern\Segment\ {
    Literal, Parameter, Wildcard
};
use FireHub\Runtime;

/**
 * ### Generates canonical routing pattern signatures
 *
 * Provides a centralized mechanism for generating structural signatures for exact and segmented routing
 * patterns.
 *
 * Literal segments are encoded using their byte lengths and original values to preserve unambiguous
 * segment boundaries.
 *
 * Parameter names and constraints are excluded from structural signatures.
 *
 * Wildcard signatures distinguish between required and optional wildcard segments.
 *
 * Signature generation is independent of transport-specific normalization and pattern matching.
 * @since 1.0.0
 */
final class Signature {

    /**
     * ### Prevents instantiation
     * @since 1.0.0
     *
     * @return void
     */
    private function __construct () {}

    /**
     * ### Generates an exact pattern signature
     *
     * <code>
     * Signature::fromExact('cache.clear');
     *
     * // 'exact:cache.clear'
     * </code>
     *
     * @since 1.0.0
     *
     * @param non-empty-string $value <p>
     * Exact routing pattern value.
     * </p>
     *
     * @return non-empty-string Exact routing pattern signature.
     */
    public static function fromExact (string $value):string {

        return 'exact:' . $value;

    }

    /**
     * ### Generates a segmented pattern signature
     *
     * Encodes literal, parameter, and wildcard segments into a canonical structural representation.
     *
     * <code>
     * Signature::fromSegments([
     *     new Literal('users'),
     *     new Parameter(new Name('id'))
     * ]);
     *
     * // 'segmented:L5:usersP;'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Signature::literal() To encode literal segments.
     * @uses \FireHub\Routing\Pattern\Segment\Literal::value() To retrieve literal segment values.
     * @uses \FireHub\Routing\Pattern\Segment\Wildcard::allowsEmpty() To distinguish wildcard requirements.
     *
     * @param list<\FireHub\Routing\Pattern\Segment\Literal| \FireHub\Routing\Pattern\Segment\Parameter<scalar>| \FireHub\Routing\Pattern\Segment\Wildcard<scalar>> $segments <p>
     * Routing pattern segments.
     * </p>
     *
     * @return non-empty-string Segmented routing pattern signature.
     */
    public static function fromSegments (array $segments):string {

        $signature = 'segmented:';

        foreach ($segments as $segment)
            $signature .= match (true) {
                $segment instanceof Literal => self::literal($segment->value()),
                $segment instanceof Parameter => 'P;',
                $segment instanceof Wildcard => $segment->allowsEmpty()
                    ? 'W0;'
                    : 'W1;'
            };

        return $signature;

    }

    /**
     * ### Generates a literal segmented pattern signature
     *
     * Encodes textual input segments using the same structural representation as literal routing pattern
     * segments.
     *
     * This allows static route indexes to retrieve matching candidates without constructing temporary
     * routing pattern objects.
     *
     * <code>
     * Signature::fromLiterals(['users', '123']);
     *
     * // 'segmented:L5:usersL3:123'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Routing\Pattern\Signature::literal() To encode literal segment values.
     *
     * @param list<string> $segments <p>
     * Literal input segments.
     * </p>
     *
     * @return non-empty-string Literal segmented pattern signature.
     */
    public static function fromLiterals (array $segments):string {

        $signature = 'segmented:';

        foreach ($segments as $segment)
            $signature .= self::literal($segment);

        return $signature;

    }

    /**
     * ### Encodes a literal segment
     *
     * Prefixes the literal value with its byte length to preserve unambiguous segment boundaries.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Inspection::length() To determine the length of the literal value.
     *
     * @param string $value <p>
     * Literal segment value.
     * </p>
     *
     * @return non-empty-string Encoded literal segment.
     */
    private static function literal (string $value):string {

        return 'L' . Runtime\Str\SB\Inspection::length($value) . ':' . $value;

    }

}