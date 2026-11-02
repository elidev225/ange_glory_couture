<?php

namespace App\Enums;

enum MessageStatus: string
{
    case Unread = 'unread';
    case Read = 'read';
    case Handled = 'handled';

    public function label(): string
    {
        return match ($this) {
            self::Unread => __('Non lu'),
            self::Read => __('Lu'),
            self::Handled => __('Traité'),
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Unread => 'gold',
            self::Read => 'navy',
            self::Handled => 'green',
        };
    }
}
