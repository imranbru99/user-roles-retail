<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0064_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->date('issued_on')->nullable();
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->string('money_state');
            $table->string('reference_code');
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0064_cash');
    }
};
