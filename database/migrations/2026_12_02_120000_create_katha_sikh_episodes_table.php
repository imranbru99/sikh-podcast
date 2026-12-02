<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katha_sikh_episodes', function (Blueprint $table) {
            $table->id();
            $table->string('katha_title');
            $table->string('speaker_name');
            $table->string('ang_or_sakhi');
            $table->date('heard_on')->nullable();
            $table->unsignedInteger('paused_minute')->default(0);
            $table->boolean('finished')->default(false);
            $table->text('takeaway')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katha_sikh_episodes');
    }
};
