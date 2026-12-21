<?php

namespace Webkul\Requirement\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Requirement\Contracts\QuoteOffer;

class QuoteOfferRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return QuoteOffer::class;
    }
}
