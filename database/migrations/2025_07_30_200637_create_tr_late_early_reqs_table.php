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
        Schema::create('tr_late_early_reqs', function (Blueprint $table) {
            $table->id();
            $table->integer('id_branch');
            $table->integer('id_empl');
            $table->date('tanggal');
            $table->string('lateEarly');
            $table->date('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_late_early_reqs');
    }
};
