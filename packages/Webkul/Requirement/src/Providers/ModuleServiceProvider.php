<?php

namespace Webkul\Requirement\Providers;

use Webkul\Core\Providers\CoreModuleServiceProvider;
use Webkul\Requirement\Models\QuoteAttachment;
use Webkul\Requirement\Models\QuoteOffer;
use Webkul\Requirement\Models\QuoteOfferItem;
use Webkul\Requirement\Models\QuoteProvider;
use Webkul\Requirement\Models\QuoteRequest;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models registered with Concord for this module.
     *
     * @var class-string[]
     */
    protected $models = [
        QuoteRequest::class,
        QuoteAttachment::class,
        QuoteProvider::class,
        QuoteOffer::class,
        QuoteOfferItem::class,
    ];
}
