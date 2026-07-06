<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('meta_per_day', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('hesap');
            $table->float('maliyet',20, 10);
            $table->integer('lead_sayisi_zoho');
            $table->integer('lead_sayisi');
            $table->integer('Zoho_Meta_Farki');
            $table->float('lead_maliyeti',20, 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('meta_per_day');
    }
};
