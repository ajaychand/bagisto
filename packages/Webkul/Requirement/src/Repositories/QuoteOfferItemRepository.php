<?php

namespace Webkul\Requirement\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Requirement\Contracts\QuoteOfferItem;

class QuoteOfferItemRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return QuoteOfferItem::class;
    }
}
