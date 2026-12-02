<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worth_snaps', function (Blueprint $table) {
            $table->id();
            $table->date('as_of')->nullable();
            $table->decimal('own', 12, 2)->default(0);
            $table->decimal('owe', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worth_snaps');
    }
};
