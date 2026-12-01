<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Service\UtilSanitize;

interface UtilSanitizeServiceInterface
{
    /**
     * Specification:
     *  - Escapes any string for safe output in HTML.
     *
     * @api
     *
     * @param string $text
     * @param bool $double
     * @param string|null $charset
     *
     * @return string
     */
    public function escapeHtml($text, $double = true, $charset = null);

    /**
     * Specification:
     *  - Filters null elements of an array recursively.
     *
     * @api
     *
     * @param array $array
     *
     * @return array
     */
    public function arrayFilterRecursive(array $array);

    /**
     * Specification:
     *  - Filters out elements of an array recursively.
     *  - Filters out all null values, empty strings, empty arrays and countables without elements.
     *  - Does not filters out boolean, numeric values and any other not blank values.
     *
     * @api
     *
     * @param array $array
     *
     * @return array
     */
    public function filterOutBlankValuesRecursively(array $array): array;

    /**
     * Specification:
     *  - Sanitizes a string value with enabled SanitizerPluginInterface's.
     *
     * @api
     *
     * @param string $value
     *
     * @return string
     */
    public function sanitizeString(string $value): string;

    /**
     * Specification:
     *  - Recursively replaces values of the array whose keys match the given sanitize keys.
     *  - Traverses nested associative and indexed arrays.
     *  - Keys are compared strictly.
     *
     * @api
     *
     * @param array<mixed> $data
     * @param array<string> $sanitizeKeys
     * @param string $sanitizedValue
     *
     * @return array<mixed>
     */
    public function sanitizeArray(array $data, array $sanitizeKeys, string $sanitizedValue = '***'): array;

    /**
     * Specification:
     *  - Returns the sanitized value if the given key matches one of the sanitize keys.
     *  - Returns the value unchanged otherwise.
     *
     * @api
     *
     * @param mixed $value
     * @param string $key
     * @param array<string> $sanitizeKeys
     * @param string $sanitizedValue
     *
     * @return mixed
     */
    public function sanitizeArrayValue(mixed $value, string $key, array $sanitizeKeys, string $sanitizedValue = '***'): mixed;
}
