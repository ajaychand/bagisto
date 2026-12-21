<?php

namespace Webkul\Requirement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Customer\Models\CustomerProxy;
use Webkul\Requirement\Contracts\QuoteOffer as QuoteOfferContract;

class QuoteOffer extends Model implements QuoteOfferContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quote_offers';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'request_id',
        'provider_id',
        'valid_until',
        'total',
        'notes',
        'exclusions',
        'status',
        'decided_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'valid_until' => 'date',
        'total' => 'decimal:2',
        'decided_at' => 'datetime',
    ];

    /**
     * The requirement this offer answers.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(QuoteRequestProxy::modelClass(), 'request_id');
    }

    /**
     * The customer account that submitted the offer.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass(), 'provider_id');
    }

    /**
     * The priced line items that make up the offer.
     */
    public function items(): HasMany
    {
        return $this->hasMany(QuoteOfferItemProxy::modelClass(), 'offer_id')->orderBy('sort_order');
    }
}
