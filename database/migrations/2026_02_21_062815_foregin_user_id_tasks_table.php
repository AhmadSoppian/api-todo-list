<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // mengubah tipe data dari column id menjadi bigint dan membuat foreign antara user_id dengan id pada table users
            $table->foreignId('user_id')->change()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // pertama menghapus foreign key
            $table->dropForeign(['user_id']);
            // lalu mengembalikan data user_id ke awal
            $table->bigInteger('user_id')->change();
        });
    }
};
