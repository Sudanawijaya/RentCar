<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('rentals', function (Blueprint $table) {
        $table->id('id_rentals');
        $table->unsignedBigInteger('id_cars');
        $table->unsignedBigInteger('id_users');
        $table->string('name_car');
        $table->string('plat', 50);
        $table->date('tanggal_disewa');
        $table->date('tanggal_kembali');
        $table->string('name');
        $table->decimal('price', 10, 2);
        $table->string('status');
        $table->timestamps();

        // Foreign key constraints
    });
}

public function down()
{
    Schema::dropIfExists('rentals');
}

};
