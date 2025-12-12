<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('name', 'name_uz');
            $table->dropColumn('description');
            $table->string('name_ru')->after('name_uz');
            $table->string('name_en')->after('name_ru');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_ru', 'name_en']);
            $table->renameColumn('name_uz', 'name');
            $table->text('description')->nullable();
        });
    }
};
