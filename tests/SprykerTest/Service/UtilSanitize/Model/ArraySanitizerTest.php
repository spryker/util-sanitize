<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Service\UtilSanitize\Model;

use Codeception\Test\Unit;
use Spryker\Service\UtilSanitize\Model\ArraySanitizer;
use Spryker\Service\UtilSanitize\Model\ArraySanitizerInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Service
 * @group UtilSanitize
 * @group Model
 * @group ArraySanitizerTest
 * Add your own group annotations below this line
 */
class ArraySanitizerTest extends Unit
{
    public const string SANITIZED_VALUE = '***';

    public function testInstantiateWithArguments(): void
    {
        $sanitizer = new ArraySanitizer([], static::SANITIZED_VALUE);

        $this->assertInstanceOf(ArraySanitizerInterface::class, $sanitizer);
    }

    public function testSanitizeValueValueShouldNotSanitizeWhenKeysNotMatching(): void
    {
        $sanitizer = new ArraySanitizer(['foo'], static::SANITIZED_VALUE);

        $this->assertSame('bar', $sanitizer->sanitizeValue('bar', 'baz'));
    }

    public function testSanitizeValueShouldReturnSanitizedWhenKeyMatches(): void
    {
        $sanitizer = new ArraySanitizer(['sanitize'], static::SANITIZED_VALUE);

        $this->assertSame(static::SANITIZED_VALUE, $sanitizer->sanitizeValue('bar', 'sanitize'));
    }

    public function testSanitizeShouldReturnNotSanitizedWhenKeysNotMatching(): void
    {
        $sanitizer = new ArraySanitizer(['sanitize'], static::SANITIZED_VALUE);

        $input = ['foo' => 'bar'];
        $expected = $input;

        $this->assertSame($expected, $sanitizer->sanitize($input));
    }

    public function testSanitizeShouldReturnSanitizedWhenKeyMatches(): void
    {
        $sanitizer = new ArraySanitizer(['sanitize'], static::SANITIZED_VALUE);

        $input = ['sanitize' => 'sanitize me'];
        $expected = ['sanitize' => static::SANITIZED_VALUE];

        $this->assertSame($expected, $sanitizer->sanitize($input));
    }

    public function testSanitizeWithInnerArrayShouldReturnSanitizedWhenKeyMatches(): void
    {
        $sanitizer = new ArraySanitizer(['sanitize', 'password'], static::SANITIZED_VALUE);

        $input = [
            'foo' => 'bar',
            'bar' => [
                'sanitize' => 'sanitize me',
            ],
            'password' => [
                'pass' => 'my secret password',
                'confirm' => 'my secret password',
            ],
        ];
        $expected = $input;
        $expected['bar']['sanitize'] = static::SANITIZED_VALUE;
        $expected['password'] = static::SANITIZED_VALUE;

        $this->assertSame($expected, $sanitizer->sanitize($input));
    }

    public function testSanitizeWithIndexedArrayShouldReturnSanitizedWhenKeyMatches(): void
    {
        $sanitizer = new ArraySanitizer(['sanitize'], static::SANITIZED_VALUE);

        $input = [
            'foo' => 'bar',
            [
                ['sanitize' => 'sanitize me'],
                ['baz' => 'bat'],
            ],
        ];
        $expected = $input;
        $expected[0][0]['sanitize'] = static::SANITIZED_VALUE;

        $this->assertSame($expected, $sanitizer->sanitize($input));
    }
}
