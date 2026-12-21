<?php

namespace Webkul\Requirement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Requirement\Contracts\QuoteOfferItem as QuoteOfferItemContract;

class QuoteOfferItem extends Model implements QuoteOfferItemContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quote_offer_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'offer_id',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'sort_order',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    /**
     * The offer this line item belongs to.
     */
    public function offer(): BelongsTo
    {
        return $this->belongsTo(QuoteOfferProxy::modelClass(), 'offer_id');
    }
}
