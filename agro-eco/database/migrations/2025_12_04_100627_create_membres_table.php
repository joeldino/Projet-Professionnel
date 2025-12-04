<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('membres', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cooperative_id')->constrained()->onDelete('cascade');
        $table->string('nom');
        $table->string('prenom');
        $table->string('telephone')->nullable();
        $table->string('sexe')->nullable();
        $table->timestamps();
    });
}

};
