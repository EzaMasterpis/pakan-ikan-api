<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\FeedingCommand;
use App\Models\FeedingLog;
use Illuminate\Http\Request;

/**
 * Endpoint yang dipakai ESP32.
 * Autentikasi sederhana: header "X-Device-Key" harus sama dengan DEVICE_KEY di .env
 */
class EspController extends Controller
{
    private function auth(Request $r): Device
    {
        abort_unless(hash_equals((string) env('DEVICE_KEY'), (string) $r->header('X-Device-Key')), 401, 'Key salah');
        return Device::where('device_code', $r->input('device_code', $r->query('device_code')))->firstOrFail();
    }

    // GET /api/esp/command?device_code=ESP32-001  (dipanggil ESP32 tiap ~3 detik)
    public function command(Request $r)
    {
        $d = $this->auth($r);
        $d->update(['last_seen' => now(), 'connection_status' => 'online']);

        // Perintah 'sent' yang tak pernah dilaporkan >60 detik dianggap gagal
        FeedingCommand::where('device_id', $d->id)->where('status', 'sent')
            ->where('sent_at', '<', now()->subSeconds(60))->get()
            ->each(fn ($c) => $this->finish($c, false, 'Tidak ada laporan dari perangkat'));

        $cmd = FeedingCommand::where('device_id', $d->id)->where('status', 'pending')->oldest()->first();
        if (!$cmd) {
            return ['command' => null];
        }
        $cmd->update(['status' => 'sent', 'sent_at' => now()]);

        return ['command' => [
            'id'      => $cmd->id,
            'action'  => 'feed',
            'portion' => $cmd->portion,
            // lama servo terbuka (ms); bisa disesuaikan temanmu setelah uji fisik
            'open_ms' => ['kecil' => 500, 'sedang' => 1000, 'besar' => 2000][$cmd->portion] ?? 1000,
        ]];
    }

    // POST /api/esp/result  {device_code, command_id, success: true|false, message?}
    public function result(Request $r)
    {
        $d = $this->auth($r);
        $data = $r->validate([
            'command_id' => 'required|integer',
            'success'    => 'required|boolean',
            'message'    => 'nullable|string|max:200',
        ]);
        $cmd = FeedingCommand::where('device_id', $d->id)->findOrFail($data['command_id']);
        if (in_array($cmd->status, ['done', 'failed'])) {
            return ['message' => 'Sudah dicatat'];
        }
        $this->finish($cmd, $data['success'], $data['message'] ?? null);
        return ['message' => 'OK'];
    }

    private function finish(FeedingCommand $cmd, bool $ok, ?string $note): void
    {
        $cmd->update(['status' => $ok ? 'done' : 'failed']);
        FeedingLog::create([
            'device_id' => $cmd->device_id, 'schedule_id' => $cmd->schedule_id,
            'feeding_datetime' => now(), 'feeding_type' => $cmd->feeding_type,
            'portion' => $cmd->portion, 'status' => $ok ? 'berhasil' : 'gagal',
            'description' => $note,
        ]);
    }
}
