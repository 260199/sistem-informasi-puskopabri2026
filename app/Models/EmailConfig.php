<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailConfig extends Model
{
    protected $fillable = [
        'enabled', 'mode', 'recipients', 'subject_template',
        'trigger_on_save', 'trigger_on_import',
        'emailjs_service_id', 'emailjs_template_id', 'emailjs_public_key',
        'webhook_url',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'trigger_on_save' => 'boolean',
            'trigger_on_import' => 'boolean',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'enabled' => (bool) $this->enabled,
            'mode' => $this->mode,
            'recipients' => $this->recipients ?? '',
            'subjectTemplate' => $this->subject_template ?? '',
            'triggerOnSave' => (bool) $this->trigger_on_save,
            'triggerOnImport' => (bool) $this->trigger_on_import,
            'emailjsServiceId' => $this->emailjs_service_id ?? '',
            'emailjsTemplateId' => $this->emailjs_template_id ?? '',
            'emailjsPublicKey' => $this->emailjs_public_key ?? '',
            'webhookUrl' => $this->webhook_url ?? '',
        ];
    }
}
