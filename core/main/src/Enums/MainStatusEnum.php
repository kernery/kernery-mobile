<?php

namespace Kernery\Main\Enums;

use Illuminate\Support\HtmlString;
use Kernery\Main\Facades\Html;
use Kernery\Main\Supports\Enum;

/**
 * @method static MainStatusEnum INACTIVE()
 * @method static MainStatusEnum ACTIVE()
 * @method static MainStatusEnum PENDING()
 */
class MainStatusEnum extends Enum
{
    public const ACTIVE = 'active';

    public const INACTIVE = 'inactive';

    public const PENDING = 'pending';

    public static $langPath = 'core/main::enums.statuses';

    public function toHtml(): string | HtmlString
    {
        return match ($this->value) {
            self::INACTIVE => Html::tag('native:chip', self::INACTIVE()->label()),
            self::PENDING => Html::tag('native:chip', self::PENDING()->label()),
            self::ACTIVE => Html::tag('native:chip', self::ACTIVE()->label()),
            default => parent::toHtml(),
        };
    }
}
