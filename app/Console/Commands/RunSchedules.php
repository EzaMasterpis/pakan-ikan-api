<?php

namespace App\Console\Commands;

use App\Models\FeedingCommand;
use App\Models\FeedingSchedule;
use Illuminate\Console\Command;

class RunSchedules extends Command
{
    protected $signature = 'feed:run-schedules';
    protected $description = 'Buat perintah pakan untuk jadwal yang jamnya tiba (dijalankan tiap menit)';

    public function handle(): int
    {
        $now = now();
        $hari = (string) $now->dayOfWeekIso; // 1=Senin ... 7=Minggu

        FeedingSchedule::where('is_active', true)->get()->each(function ($s) use ($now, $hari) {
            if (!in_array($hari, explode(',', $s->days_of_week))) return;
            if (substr($s->feeding_time, 0, 5) !== $now->format('H:i')) return;
            if ($s->last_run_at && $s->last_run_at->isSameMinute($now)) return; // anti dobel

            FeedingCommand::create([
                'device_id' => $s->device_id, 'schedule_id' => $s->id,
                'feeding_type' => 'otomatis', 'portion' => $s->portion,
            ]);
            $s->update(['last_run_at' => $now]);
            $this->info("Jadwal #{$s->id} dijalankan");
        });
        return self::SUCCESS;
    }
}
