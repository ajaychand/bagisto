<?php

namespace Webkul\Requirement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Category\Models\CategoryProxy;
use Webkul\Customer\Models\CustomerProxy;
use Webkul\Requirement\Contracts\QuoteRequest as QuoteRequestContract;

class QuoteRequest extends Model implements QuoteRequestContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quote_requests';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'uuid',
        'customer_id',
        'category_id',
        'title',
        'description',
        'locality',
        'quantity',
        'needed_by',
        'status',
        'closed_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'needed_by' => 'date',
        'closed_at' => 'datetime',
    ];

    /**
     * The customer who posted the requirement.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass());
    }

    /**
     * The category the requirement falls under, if one was chosen.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryProxy::modelClass());
    }

    /**
     * Photos and documents attached to the requirement.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(QuoteAttachmentProxy::modelClass(), 'request_id');
    }

    /**
     * Providers the requirement has been sent to.
     */
    public function providers(): HasMany
    {
        return $this->hasMany(QuoteProviderProxy::modelClass(), 'request_id');
    }

    /**
     * Offers submitted against the requirement.
     */
    public function offers(): HasMany
    {
        return $this->hasMany(QuoteOfferProxy::modelClass(), 'request_id');
    }
}
