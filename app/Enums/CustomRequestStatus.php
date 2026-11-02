<?php

namespace App\Enums;

enum CustomRequestStatus: string
{
    case New = 'new';
    case InDiscussion = 'in_discussion';
    case QuoteSent = 'quote_sent';
    case Accepted = 'accepted';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => __('Nouvelle'),
            self::InDiscussion => __('En discussion'),
            self::QuoteSent => __('Devis envoyé'),
            self::Accepted => __('Acceptée'),
            self::Completed => __('Terminée'),
            self::Cancelled => __('Annulée'),
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::New => 'gold',
            self::InDiscussion, self::QuoteSent => 'navy',
            self::Accepted => 'blue',
            self::Completed => 'green',
            self::Cancelled => 'gray',
        };
    }
}
