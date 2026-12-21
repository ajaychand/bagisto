<?php

namespace Webkul\Requirement\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Requirement\Contracts\QuoteAttachment;

class QuoteAttachmentRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return QuoteAttachment::class;
    }
}
