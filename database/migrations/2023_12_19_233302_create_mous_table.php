<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMousTable extends Migration
{
    public function up()
    {
        Schema::create('mous', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('ket');
            $table->string('berkas');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mous');
    }
}