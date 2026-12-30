<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->text('whatsapp_api_token')->nullable()->change();
            $table->string('whatsapp_phone_number_id', 64)->nullable()->after('whatsapp_api_token');
            $table->string('whatsapp_api_version', 16)->default('v21.0')->after('whatsapp_phone_number_id');
            $table->string('whatsapp_template_language', 16)->default('id')->after('whatsapp_api_version');
            $table->string('whatsapp_template_invoice', 100)->nullable()->after('whatsapp_template_language');
            $table->string('whatsapp_template_paid', 100)->nullable()->after('whatsapp_template_invoice');
            $table->string('whatsapp_template_broadcast', 100)->nullable()->after('whatsapp_template_paid');
            $table->string('whatsapp_webhook_verify_token', 100)->nullable()->after('whatsapp_template_broadcast');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_phone_number_id',
                'whatsapp_api_version',
                'whatsapp_template_language',
                'whatsapp_template_invoice',
                'whatsapp_template_paid',
                'whatsapp_template_broadcast',
                'whatsapp_webhook_verify_token',
            ]);
            $table->string('whatsapp_api_token')->nullable()->change();
        });
    }
};
