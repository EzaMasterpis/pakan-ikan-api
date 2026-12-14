<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $t) {
            $t->id();
            $t->string('device_name');
            $t->string('device_code')->unique();
            $t->string('connection_status')->default('offline');
            $t->dateTime('last_seen')->nullable();
            $t->timestamps();
        });

        Schema::create('feeding_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained()->cascadeOnDelete();
            $t->time('feeding_time');
            $t->string('days_of_week');              // contoh: "1,2,3,4,5,6,7" (1=Senin)
            $t->string('portion')->default('sedang'); // kecil|sedang|besar
            $t->boolean('is_active')->default(true);
            $t->dateTime('last_run_at')->nullable();
            $t->timestamps();
        });

        // Antrean perintah untuk ESP32 (tabel tambahan, tidak ada di DPPL)
        Schema::create('feeding_commands', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained()->cascadeOnDelete();
            $t->foreignId('schedule_id')->nullable()->constrained('feeding_schedules')->nullOnDelete();
            $t->string('feeding_type');               // manual|otomatis
            $t->string('portion')->default('sedang');
            $t->string('status')->default('pending'); // pending|sent|done|failed
            $t->dateTime('sent_at')->nullable();
            $t->timestamps();
        });

        Schema::create('feeding_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained()->cascadeOnDelete();
            $t->foreignId('schedule_id')->nullable()->constrained('feeding_schedules')->nullOnDelete();
            $t->dateTime('feeding_datetime');
            $t->string('feeding_type');
            $t->string('portion')->default('sedang');
            $t->string('status');                     // berhasil|gagal
            $t->text('description')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_logs');
        Schema::dropIfExists('feeding_commands');
        Schema::dropIfExists('feeding_schedules');
        Schema::dropIfExists('devices');
    }
};
