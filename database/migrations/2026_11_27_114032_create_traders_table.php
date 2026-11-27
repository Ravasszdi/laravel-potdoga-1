<?php

use App\Models\Trader;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('traders', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("name");
            $table->string("description");
            $table->string("country");
        });

        Trader::create([
            "name"=>"Temetkezési válalat!",
            "description"=>"elégé egyértelmű hogy mit csinálnak",
            "country"=>"Zettország",
        ]);
        Trader::create([
            "name"=>"Tanárnő inc.",
            "description"=>"A dolgozat javítás mester fokon!",
            "country"=>"Magyaroszág",
        ]);
        Trader::create([
            "name"=>"haza akarok menni inc.",
            "description"=>"haza akarok menni!",
            "country"=>"OTTHON!!!",
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traders');
    }
};
