<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class EmailLog extends Model
{
    public const STATUSES = ['queued' => 'Queued', 'sent' => 'Sent', 'failed' => 'Failed'];

    protected $fillable = ['template_key', 'recipient', 'subject', 'status', 'error', 'is_test', 'sent_at'];

    protected function casts(): array
    {
        return ['is_test' => 'boolean', 'sent_at' => 'datetime'];
    }
}
