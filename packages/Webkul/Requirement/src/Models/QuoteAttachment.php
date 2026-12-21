<?php

namespace Webkul\Requirement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Requirement\Contracts\QuoteAttachment as QuoteAttachmentContract;

class QuoteAttachment extends Model implements QuoteAttachmentContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'quote_attachments';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'request_id',
        'path',
        'original_name',
        'mime_type',
        'size',
    ];

    /**
     * The requirement this file belongs to.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(QuoteRequestProxy::modelClass(), 'request_id');
    }
}
