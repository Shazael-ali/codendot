<?php

namespace app\twig\filters;

use app\lib\TwigFilter;

class Number extends TwigFilter
{
    public function __construct(
        public $content,
    ) {
    }

    public static function name(): string
    {
        return 'number';
    }

    public function execute()
    {
        return (float) $this->content;
    }
}
