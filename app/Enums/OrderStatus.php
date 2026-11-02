<?php

namespace App\Enums;

enum OrderStatus: string
{
    case New = 'new';
    case Consultation = 'consultation';
    case InProgress = 'in_progress';
    case Fitting = 'fitting';
    case Ready = 'ready';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => __('Nouvelle'),
            self::Consultation => __('Consultation'),
            self::InProgress => __('En confection'),
            self::Fitting => __('Essayage'),
            self::Ready => __('Prête'),
            self::Delivered => __('Livrée'),
            self::Cancelled => __('Annulée'),
        };
    }

    /**
     * Tone used by the status badges, mapped to classes in the views.
     */
    public function tone(): string
    {
        return match ($this) {
            self::New => 'gold',
            self::Consultation, self::InProgress => 'navy',
            self::Fitting => 'blue',
            self::Ready, self::Delivered => 'green',
            self::Cancelled => 'gray',
        };
    }

    public function isOpen(): bool
    {
        return ! in_array($this, [self::Delivered, self::Cancelled], true);
    }

    /**
     * @return list<self>
     */
    public static function open(): array
    {
        return array_values(array_filter(self::cases(), fn (self $status): bool => $status->isOpen()));
    }
}
