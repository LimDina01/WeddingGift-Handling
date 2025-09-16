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
    Schema::create('gifts', function (Blueprint $table) {
        $table->id();
        $table->string('guest_name')->nullable();
        $table->decimal('usd_amount', 10, 2)->default(0);
        $table->decimal('khr_amount', 15, 0)->default(0);
        $table->enum('source', ['Cash','Envelope','Bank'])->default('Cash');
        $table->string('other')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
