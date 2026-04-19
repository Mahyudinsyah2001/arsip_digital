<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuratMasuksTable extends Migration
{
    public function up()
    {
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat');
            $table->date('masuk');
            $table->string('perihal');
            $table->string('penerima');
            $table->string('pengirim');
            $table->string('berkas');
            $table->string('ttd');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('surat_masuks');
    }
}