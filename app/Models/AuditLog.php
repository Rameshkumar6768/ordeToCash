<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'auditable_type',
        'auditable_id',
        'user_id',
        'from_status',
        'to_status',
        'comment',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $type, int $id, ?string $from, string $to, ?string $comment = null, ?int $userId = null): self
    {
        return self::create([
            'auditable_type' => $type,
            'auditable_id' => $id,
            'user_id' => $userId ?? auth()->id(),
            'from_status' => $from,
            'to_status' => $to,
            'comment' => $comment,
            'created_at' => now(),
        ]);
    }
}
