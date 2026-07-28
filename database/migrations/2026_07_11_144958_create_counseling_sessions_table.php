<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counseling_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('counselor_user_id')->constrained('users');
            $table->dateTime('session_date');
            $table->string('session_type');
            $table->text('notes')->nullable();
            $table->text('outcome')->nullable();
            $table->boolean('follow_up_needed')->default(false);
            $table->date('next_session_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counseling_sessions');
    }
};