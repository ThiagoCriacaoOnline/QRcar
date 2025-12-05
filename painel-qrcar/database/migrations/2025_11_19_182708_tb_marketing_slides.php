<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        if(!Schema::hasTable('tb_marketing_slides')) {
            Schema::create('tb_marketing_slides', function(Blueprint $table) {
                $table->id();
                $table->string('image', 255);
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->string('url')->nullable();
                $table->string('internal_service')->nullable();
                $table->enum('redirect_type', ['external', 'internal'])->nullable();
                $table->string('target')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if(!Schema::hasTable('tb_marketing_popups')) {
            Schema::create('tb_marketing_popups', function(Blueprint $table) {
                $table->id();
                $table->string('image', 255);
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->string('url')->nullable();
                $table->string('internal_service')->nullable();
                $table->enum('redirect_type', ['external', 'internal'])->nullable();
                $table->string('target')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }


    public function down(): void
    {
        Schema::dropIfExists('tb_marketing_slides');
        Schema::dropIfExists('tb_marketing_popups');
    }
};
