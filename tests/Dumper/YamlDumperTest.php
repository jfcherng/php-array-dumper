<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper\Test\Dumper;

use Jfcherng\ArrayDumper\Dumper\YamlDumper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
#[CoversClass(YamlDumper::class)]
final class YamlDumperTest extends AbstractDumperTestCase
{
    protected static $dumperName = 'yaml';

    protected static $dumperOptions = [
        'indent' => 2,
        'inline' => 2,
    ];

    /**
     * Test YamlDumper::dump().
     *
     * @param array  $input  the input
     * @param string $output the expected output
     */
    #[DataProvider('provideDumpCases')]
    public function testDump(array $input, string $output): void
    {
        self::assertSame($output, rtrim(self::$dumper->dump($input)));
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
                    '*' => 'bar',
                    'deep' => [
                        'list' => ['zero', 'one', '二'],
                        'map' => ['zero' => 0, 'one' => 1, '二' => 2],
                    ],
                ],
                <<<'EOT'
                0: zero
                '*': bar
                deep:
                  list: [zero, one, 二]
                  map: { zero: 0, one: 1, 二: 2 }
                EOT,
            ],
        ];
    }
}
