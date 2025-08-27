<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('host_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->string('referred_email'); // Friend's email
            $table->string('referral_code')->unique(); // Unique referral code
            $table->enum('status', ['pending', 'completed', 'rewarded'])->default('pending'); 
            $table->timestamps();

            $table->index('referrer_id');
            $table->index('referred_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('host_referrals');
    }
};
