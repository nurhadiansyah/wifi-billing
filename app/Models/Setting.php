<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp_api_token',
        'whatsapp_phone_number_id',
        'whatsapp_api_version',
        'whatsapp_template_language',
        'whatsapp_template_invoice',
        'whatsapp_template_paid',
        'whatsapp_template_broadcast',
        'whatsapp_webhook_verify_token',
        'auto_reminder',
        'reminder_days_before',
    ];

    protected $casts = [
        'auto_reminder' => 'boolean',
        'reminder_days_before' => 'integer',
    ];
}
