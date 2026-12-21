<?php

namespace Webkul\Requirement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\CustomerProxy;
use Webkul\Requirement\Contracts\QuoteProvider as QuoteProviderContract;

class QuoteProvider extends Model implements QuoteProviderContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quote_providers';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'request_id',
        'provider_id',
        'status',
    ];

    /**
     * The requirement that was sent to the provider.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(QuoteRequestProxy::modelClass(), 'request_id');
    }

    /**
     * The customer account acting as the provider.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass(), 'provider_id');
    }
}
