<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Extra answers from the franchise form. All optional, so older rows stay valid.
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('email', 150)->nullable();
            $table->string('space', 40)->nullable();
            $table->string('timeline', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['email', 'space', 'timeline']);
        });
    }
};
