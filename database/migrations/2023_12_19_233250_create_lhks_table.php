<?php
// File migrasi (create_lhks_table.php)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLhksTable extends Migration
{
    public function up()
    {
        Schema::create('lhks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tahun');
            $table->string('status');
            $table->string('bidang');
            $table->string('berkas');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('lhks');
    }
}