<?php

use App\Models\Event;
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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("name");
            $table->dateTime("time");
            $table->string("address");
            $table->foreignId("trader_id")->constrained();
        });

        Event::create([
            "name"=>"Misi kiugrik az ablakon",
            "time"=>fake()->dateTime(),
            "address"=>"ITT",
            "trader_id"=>1,
        ]);
        Event::create([
            "name"=>"Misi dolgozata egyeslesz!",
            "time"=>fake()->dateTime(),
            "address"=>"Ott",
            "trader_id"=>2,
        ]);
        Event::create([
            "name"=>"10 ok miért nem szeretem a Laravelt!!!!",
            "time"=>fake()->dateTime(),
            "address"=>"igen kitaláltad",
            "trader_id"=>3,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
