<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // integer, auto increment (primary key)

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade'); // foreign key ke users

            $table->string('title'); // judul buku
            $table->string('author'); // penulis
            $table->integer('year'); // tahun terbit
            $table->integer('stock')->default(1); // default 1
            $table->text('description')->nullable(); // boleh kosong

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

