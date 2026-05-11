<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Unit VI: Migration updates tickets table with academic priority tagging.
        Schema::table('tickets', function (Blueprint $table) {
            $table->enum('priority', ['urgent', 'normal', 'low'])->default('normal')->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('priority');
        });
    }
};
