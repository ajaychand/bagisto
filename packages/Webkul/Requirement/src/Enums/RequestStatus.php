<?php

namespace Webkul\Requirement\Enums;

class RequestStatus
{
    /**
     * Customer has posted the requirement, awaiting admin matching.
     */
    public const SUBMITTED = 'submitted';

    /**
     * Admin has sent the requirement to one or more providers.
     */
    public const MATCHING = 'matching';

    /**
     * At least one provider has submitted an offer.
     */
    public const OFFERS_RECEIVED = 'offers_received';

    /**
     * Customer has accepted one offer.
     */
    public const ACCEPTED = 'accepted';

    /**
     * Request has been closed without an accepted offer.
     */
    public const CLOSED = 'closed';

    /**
     * Request has been cancelled by the customer or admin.
     */
    public const CANCELLED = 'cancelled';

    /**
     * Return every valid status as a flat array.
     */
    public static function all(): array
    {
        return [
            self::SUBMITTED,
            self::MATCHING,
            self::OFFERS_RECEIVED,
            self::ACCEPTED,
            self::CLOSED,
            self::CANCELLED,
        ];
    }

    /**
     * Check whether the given status ends the request.
     */
    public static function isTerminal(string $status): bool
    {
        return in_array($status, [self::ACCEPTED, self::CLOSED, self::CANCELLED], true);
    }
}
