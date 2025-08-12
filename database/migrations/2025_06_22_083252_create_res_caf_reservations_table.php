<?php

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
        Schema::create('res_caf_reservations', function (Blueprint $table) {
         $table->id();
        $table->unsignedBigInteger('user_id');
        $table->string('name'); // اسم من يقوم بالحجز
        $table->decimal('tax', 8, 2);
        $table->date('date_start');
        $table->date('date_end');
        $table->enum('rev_type', ['مطعم', 'كافيتريا', 'مسبح']);
        $table->unsignedInteger('number_of_person');
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_caf_reservations');
    }
};
