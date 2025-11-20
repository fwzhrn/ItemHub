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
        Schema::create('stores', function (Blueprint $table) {
            $table->id(); // id_toko
            $table->string('name', 100); // nama_toko
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('user_id'); // id_user
            $table->string('contact', 50)->nullable();
            $table->string('image')->nullable(); // kolom foto toko
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
