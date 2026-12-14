<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper\Test\Dumper;

use Jfcherng\ArrayDumper\Dumper\XmlDumper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
#[CoversClass(XmlDumper::class)]
final class XmlDumperTest extends AbstractDumperTestCase
{
    protected static $dumperName = 'xml';

    protected static $dumperOptions = [
        'encoding' => 'UTF-8',
        'keySpaceToUnderscore' => true,
        'minify' => false,
        'root' => 'root',
        'rootAttr' => [],
        'version' => '1.0',
    ];

    /**
     * Test XmlDumper::dump().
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
                    'Good guy' => [
                        '_attributes' => ['attr1' => 'value'],
                        'name' => 'Luke Skywalker',
                        'weapon' => 'Lightsaber',
                    ],
                    'Bad guy' => [
                        'name' => 'Sauron',
                        'weapon' => 'Evil Eye ',
                    ],
                ],
                <<<'EOT'
                <?xml version="1.0" encoding="UTF-8"?>
                <root>
                  <Good_guy attr1="value">
                    <name>Luke Skywalker</name>
                    <weapon>Lightsaber</weapon>
                  </Good_guy>
                  <Bad_guy>
                    <name>Sauron</name>
                    <weapon>Evil Eye </weapon>
                  </Bad_guy>
                </root>
                EOT,
            ],
        ];
    }
}
