<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('cultures', function (Blueprint $table) {
            $table->id();
            $table->string('nom');          // nom de la culture
            $table->string('image');        // nom de l'image (ex : carote.jpg)
            $table->text('description')->nullable(); // description facultative
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cultures');
    }
};
