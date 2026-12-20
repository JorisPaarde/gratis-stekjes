<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\SafeEncrypted;
use App\Models\Concerns\HasSafeEncryptedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasSafeEncryptedAttributes;

    public $timestamps = false;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'body',
        'image_disk',
        'image_path',
        'image_thumb_path',
        'image_mime',
        'image_width',
        'image_height',
        'image_bytes',
        'read_at',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'body' => SafeEncrypted::class,
            'image_width' => 'integer',
            'image_height' => 'integer',
            'image_bytes' => 'integer',
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
