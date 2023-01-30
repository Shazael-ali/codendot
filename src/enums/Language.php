<?php

namespace app\enums;

enum Language: string
{
    case ENGLISH = 'en';
    case FRENCH = 'fr';
    case ARABIC = 'ar';

    use \app\components\BaseEnum;
}
