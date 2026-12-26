<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The form now takes feedback too, so each row needs a topic and the city is optional.
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('topic', 30)->default('Franchise')->after('id');
            $table->string('city', 100)->nullable()->change();
        });
    }

    // City stays optional on rollback because feedback rows may not have one.
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn('topic');
        });
    }
};
