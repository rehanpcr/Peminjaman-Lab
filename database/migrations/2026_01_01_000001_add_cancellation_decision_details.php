<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('cancellation_reason', 500)->nullable();
            $table->dateTime('cancellation_requested_at')->nullable();
            $table->foreignId('cancellation_decided_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('cancellation_decided_at')->nullable();
            $table->string('cancellation_decision_note', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cancellation_decided_by');
            $table->dropColumn(['cancellation_reason', 'cancellation_requested_at', 'cancellation_decided_at', 'cancellation_decision_note']);
        });
    }
};
