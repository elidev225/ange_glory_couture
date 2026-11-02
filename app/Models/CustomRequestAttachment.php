<?php

namespace App\Models;

use Database\Factories\CustomRequestAttachmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['custom_request_id', 'path', 'original_name'])]
class CustomRequestAttachment extends Model
{
    /** @use HasFactory<CustomRequestAttachmentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<CustomRequest, $this>
     */
    public function customRequest(): BelongsTo
    {
        return $this->belongsTo(CustomRequest::class);
    }
}
