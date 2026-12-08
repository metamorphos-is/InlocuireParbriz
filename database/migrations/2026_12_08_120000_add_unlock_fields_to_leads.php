<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Link scurt de cerere (/c/{token}) + deblocare plătită a datelor clientului. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('unlock_token', 16)->nullable()->unique();
            $table->decimal('unlock_price', 8, 2)->nullable();
            $table->timestamp('link_sent_at')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->decimal('paid_amount', 8, 2)->nullable();
            $table->string('paid_phone', 32)->nullable();
            $table->string('paid_email')->nullable();
            $table->string('paid_owner_key', 40)->nullable();
            $table->string('stripe_session_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropUnique(['unlock_token']);
            $table->dropIndex(['paid_at']);
            $table->dropColumn(['unlock_token', 'unlock_price', 'link_sent_at', 'paid_at', 'paid_amount', 'paid_phone', 'paid_email', 'paid_owner_key', 'stripe_session_id']);
        });
    }
};
