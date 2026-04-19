<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSksTable extends Migration
{
    public function up()
    {
        Schema::create('sks', function (Blueprint $table) {
            $table->id();
            $table->string('no_sk');
            $table->date('tanggal');
            $table->string('ket');
            $table->string('berkas');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sks');
    }
}