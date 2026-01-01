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
        Schema::table('rfid_information', function (Blueprint $table) {
            $table->dropPrimary(['rfid_tag']);
            $table->bigInteger('rfid_tag')->change();
            $table->primary('rfid_tag');
            $table->longText('tag_info')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rfid_information', function (Blueprint $table) {
            $table->char('rfid_tag', 16)->unique()->primary()->change();
            $table->string('tag_info')->change();
        });
    }
};
