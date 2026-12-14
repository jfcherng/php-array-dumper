<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper\Test\Dumper;

use Jfcherng\ArrayDumper\Dumper\PhpDumper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
#[CoversClass(PhpDumper::class)]
final class PhpDumperTest extends AbstractDumperTestCase
{
    protected static $dumperName = 'php';

    protected static $dumperOptions = [
        'indent' => 4,
        'minify' => false,
        'shortArray' => true,
    ];

    /**
     * Test PhpDumper::dump().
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
                    'foo' => 'bar',
                ],
                <<<'EOT'
                <?php

                return [
                    0 => 'zero',
                    'foo' => 'bar',
                ];
                EOT,
            ],
            [
                ['zero', 'one', '二'],
                <<<'EOT'
                <?php

                return [
                    0 => 'zero',
                    1 => 'one',
                    2 => '二',
                ];
                EOT,
            ],
        ];
    }
}
