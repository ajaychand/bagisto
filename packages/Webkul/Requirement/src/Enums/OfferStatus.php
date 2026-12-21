<?php

namespace Webkul\Requirement\Enums;

class OfferStatus
{
    /**
     * Provider's offer is recorded and open for the customer to compare.
     */
    public const SUBMITTED = 'submitted';

    /**
     * Customer accepted this offer.
     */
    public const ACCEPTED = 'accepted';

    /**
     * Customer declined this offer, or another offer was accepted.
     */
    public const DECLINED = 'declined';

    /**
     * Offer passed its validity date without a decision.
     */
    public const EXPIRED = 'expired';

    /**
     * Return every valid status as a flat array.
     */
    public static function all(): array
    {
        return [self::SUBMITTED, self::ACCEPTED, self::DECLINED, self::EXPIRED];
    }
}
