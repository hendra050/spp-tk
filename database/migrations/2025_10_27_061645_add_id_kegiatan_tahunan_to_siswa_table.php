<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdKegiatanTahunanToSiswaTable extends Migration
{
    public function up()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->foreignId('id_kegiatan_tahunan')
                ->nullable()
                ->after('id_spp')
                ->constrained('kegiatan_tahunan')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['id_kegiatan_tahunan']);
            $table->dropColumn('id_kegiatan_tahunan');
        });
    }
}