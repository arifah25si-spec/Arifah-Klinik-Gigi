<?php

use App\Models\Layanan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('layanan_id')
                ->constrained((new Layanan)->getTable())
                ->cascadeOnDelete();

            $table->string('filename');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_images');
    }
};
