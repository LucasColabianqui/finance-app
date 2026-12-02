<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('symbol');
            $table->integer('quantity');
            $table->timestamps();
            
            $table->unique(['user_id', 'symbol']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('portfolio');
    }
};