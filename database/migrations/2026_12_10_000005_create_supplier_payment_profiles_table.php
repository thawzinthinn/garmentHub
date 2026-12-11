<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supplier_payment_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('supplier_profile_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('methods');
            $table->json('details');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payment_profiles');
    }
};
