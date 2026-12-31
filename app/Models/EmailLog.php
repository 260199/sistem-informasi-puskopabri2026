<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'event_type', 'mode', 'recipients', 'subject',
        'summary_text', 'status', 'payload', 'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'eventType' => $this->event_type,
            'mode' => $this->mode,
            'recipients' => $this->recipients,
            'subject' => $this->subject,
            'summaryText' => $this->summary_text,
            'status' => $this->status,
            'payload' => $this->payload,
            'timestamp' => $this->sent_at?->toISOString(),
        ];
    }
}
