<?php

namespace Webkul\Requirement\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Requirement\Contracts\QuoteProvider;

class QuoteProviderRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return QuoteProvider::class;
    }
}
