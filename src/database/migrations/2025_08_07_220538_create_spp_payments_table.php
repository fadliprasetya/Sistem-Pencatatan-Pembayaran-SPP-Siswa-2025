<?php

// database/migrations/xxxx_xx_xx_create_spp_payments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('spp_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained()->cascadeOnDelete();
            $table->integer('amount');
            $table->date('paid_at');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('spp_payments');
    }
};
