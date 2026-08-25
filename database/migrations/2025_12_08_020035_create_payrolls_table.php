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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained()->onDelete('cascade');
            $table->year('tahun');
            $table->unsignedTinyInteger('bulan');
            $table->unique(['perusahaan_id', 'tahun', 'bulan']);
<<<<<<< HEAD
            $table->softDeletes();
=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
