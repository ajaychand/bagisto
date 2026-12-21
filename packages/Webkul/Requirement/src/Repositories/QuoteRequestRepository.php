<?php

namespace Webkul\Requirement\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Requirement\Contracts\QuoteRequest;

class QuoteRequestRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return QuoteRequest::class;
    }
}
