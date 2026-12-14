<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper\Dumper;

use Jfcherng\ArrayDumper\Core\AbstractDumper;
use Jfcherng\ArrayDumper\Utility;

final class JsonDumper extends AbstractDumper
{
    /**
     * {@inheritdoc}
     */
    public const EXTENSION = 'json';

    /**
     * Default indent spaces in PHP json_encode().
     *
     * @var int
     */
    public const PHP_JSON_INDENT = 4;

    /**
     * @see http://php.net/manual/en/function.json-encode.php
     */
    protected static $optionsDef = [
        // numbers of spaces used as indentation
        'indent' => 4,
        // the maximum depth
        'depth' => 512,
        // json_encode() options
        'flags' => \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE,
        // minify the output
        'minify' => false,
    ];

    public function pureDump(array $array): string
    {
        $export = json_encode(
            $array,
            Utility::configBit(
                $this->options['flags'],
                \JSON_PRETTY_PRINT,
                !$this->options['minify'],
            ),
            $this->options['depth'],
        );

        if ($this->options['indent'] !== self::PHP_JSON_INDENT) {
            $export = preg_replace_callback(
                '/^ ++/umS',
                fn (array $matches): string => str_repeat(
                    ' ',
                    $this->options['indent'] * \strlen($matches[0]) / self::PHP_JSON_INDENT,
                ),
                $export,
            );
        }

        return $export;
    }
}
