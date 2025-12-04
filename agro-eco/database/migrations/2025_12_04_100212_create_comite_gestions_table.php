<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('comite_gestions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cooperative_id')->constrained()->onDelete('cascade');
        $table->string('nom');
        $table->string('poste'); // président, SG, trésorier…
        $table->string('telephone')->nullable();
        $table->timestamps();
    });
}

};
