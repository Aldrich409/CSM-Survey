<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->timestamps();
        });

        Schema::create('csm_responses', function (Blueprint $table) {
            $table->id();
            $table->string('control_no')->nullable();
            $table->date('transaction_date');
            $table->foreignId('office_id')->nullable()->constrained()->nullOnDelete();
           
            $table->string('client_type'); 
            $table->integer('age');
            $table->string('gender');
            $table->string('transaction_type');

        
            $table->unsignedTinyInteger('cc1');
            $table->unsignedTinyInteger('cc2')->nullable();
            $table->unsignedTinyInteger('cc3')->nullable();

         
            for ($i = 0; $i <= 8; $i++) {
                $table->unsignedTinyInteger("sqd{$i}");
            }

            $table->text('suggestions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('csm_responses');
        Schema::dropIfExists('offices');
    }
};