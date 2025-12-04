<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
public function up()
{
    Schema::create('cooperatives', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('localite');
        $table->text('description')->nullable();
        $table->date('date_creation')->nullable();
        $table->timestamps();
    });
}

};
