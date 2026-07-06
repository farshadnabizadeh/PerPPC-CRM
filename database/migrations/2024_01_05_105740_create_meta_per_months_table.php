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
        Schema::create('meta_per_months', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('title');
            $table->float('Harcama',20, 10);
            $table->integer('lead_sayisi_zoho');
            $table->integer('lead_sayisi_facebook');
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
        Schema::dropIfExists('meta_per_months');
    }
};
