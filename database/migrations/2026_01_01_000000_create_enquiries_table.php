<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Create the private inbox used by the franchise form.
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            // Store the phone as text because it is an identifier, not a quantity.
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 10);
            $table->string('city', 100);
            $table->text('message')->nullable();
            $table->timestamp('consented_at');
        });
    }

    // Undo only this migration during an intentional rollback.
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};