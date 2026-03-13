<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('comments', function (Blueprint $table) {
            // Kita tambah kolom balasan_admin setelah kolom isi_komentar
            $table->text('balasan_admin')->nullable()->after('isi_komentar');
        });
    }

    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('balasan_admin');
        });
    }
};
