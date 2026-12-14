<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper\Test\Dumper;

use Jfcherng\ArrayDumper\Dumper\JsonDumper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
#[CoversClass(JsonDumper::class)]
final class JsonDumperTest extends AbstractDumperTestCase
{
    protected static $dumperName = 'json';

    protected static $dumperOptions = [
        'flags' => \JSON_UNESCAPED_UNICODE,
        'indent' => 4,
        'minify' => false,
    ];

    /**
     * Test JsonDumper::dump().
     *
     * @param array  $input  the input
     * @param string $output the expected output
     */
    #[DataProvider('provideDumpCases')]
    public function testDump(array $input, string $output): void
    {
        self::assertSame($output, self::$dumper->dump($input));
    }

    /**
     * Provides testcases.
     *
     * @return array the testcases
     */
    public static function provideDumpCases(): iterable
    {
        return [
            [
                [
                    0 => 'zero',
                    'foo' => 'bar',
                ],
                <<<'EOT'
                {
                    "0": "zero",
                    "foo": "bar"
                }
                EOT,
            ],
            [
                ['zero', 'one', '二'],
                <<<'EOT'
                [
                    "zero",
                    "one",
                    "二"
                ]
                EOT,
            ],
        ];
    }
}
