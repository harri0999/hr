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
        Schema::create('mst_employees', function (Blueprint $table) {
            $table->id();
            $table->integer('branch_id');
            $table->integer('dept_id');
            $table->integer('grade_id');
            $table->string('nip')->nullable();
            $table->string('employee_name');            
            $table->string('jabatan');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('pendidikan')->nullable();
            $table->string('tmptlahir')->nullable();
            $table->date('tgllahir')->nullable();
            $table->date('tglmasuk')->nullable();
            $table->string('photo')->nullable();
            $table->string('aktif')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_employees');
    }
};
