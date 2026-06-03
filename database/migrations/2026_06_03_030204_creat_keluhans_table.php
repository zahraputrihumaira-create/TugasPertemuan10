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
        Schema::create('keluhan', function (Blueprint $table) {
            $table->id();
            $table->text('keluhan');
            $table->enum('status', ['sent','reviewed','on progres','rejected','approved'])->default('sent');
            $table->text('rejected_reason')->nullable();
            $table->foreignId('masyarakat_id')->constrained('masyarakats')->onDelete('set null');
            $table->timestamps();
         });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void 
    {
        Schema::dropIfExist('keluhan');
    }
};