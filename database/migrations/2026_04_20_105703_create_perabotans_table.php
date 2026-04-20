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
    Schema::create('perabotans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_perabotan');
        $table->string('jenis');
        $table->integer('stok');
        $table->decimal('harga', 10, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('perabotans');
}
};
