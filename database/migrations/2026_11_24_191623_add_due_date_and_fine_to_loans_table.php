<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('loans', function (Blueprint $table) {
        if (!Schema::hasColumn('loans', 'due_date')) {
            $table->date('due_date')->nullable();
        }
        if (!Schema::hasColumn('loans', 'fine_book')) {
            $table->string('fine_book')->nullable();
        }
    });
}

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'fine_book']);
        });
    }
};