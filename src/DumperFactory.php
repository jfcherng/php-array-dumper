<?php

declare(strict_types=1);

namespace Jfcherng\ArrayDumper;

use Jfcherng\ArrayDumper\Core\AbstractDumper;

final class DumperFactory
{
    /**
     * Dumper singletons.
     *
     * @var array
     */
    private static $singletons = [];

    /**
     * The constructor.
     */
    private function __construct()
    {
    }

    /**
     * Get a dumper object.
     *
     * @param string $dumper  the dumper
     * @param mixed  ...$args the arguments
     *
     * @return AbstractDumper a new dumper object
     */
    public static function make(string $dumper, ...$args): AbstractDumper
    {
        $class = self::getClassName($dumper);

        return new $class(...$args);
    }

    /**
     * Get the dumper instance.
     *
     * @param string $dumper the dumper
     *
     * @return AbstractDumper the instance
     */
    public static function getInstance(string $dumper): AbstractDumper
    {
        $class = self::getClassName($dumper);

        if (!isset(self::$singletons[$class])) {
            self::$singletons[$class] = new $class();
        }

        return self::$singletons[$class];
    }

    /**
     * Get the class name for the dumper.
     *
     * @param string $dumper the dumper
     *
     * @return string the class name
     */
    private static function getClassName(string $dumper): string
    {
        return __NAMESPACE__ . '\\Dumper\\' . ucfirst($dumper) . 'Dumper';
    }
}
