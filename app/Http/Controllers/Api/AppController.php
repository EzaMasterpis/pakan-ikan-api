<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\FeedingCommand;
use App\Models\FeedingLog;
use App\Models\FeedingSchedule;
use Illuminate\Http\Request;

/** Endpoint yang dipakai APLIKASI ANDROID. */
class AppController extends Controller
{
    private function device(): Device
    {
        return Device::firstOrFail();
    }

    // GET /api/device
    public function device_status()
    {
        $d = $this->device();
        return [
            'device_name' => $d->device_name,
            'device_code' => $d->device_code,
            'online'      => $d->isOnline(),
            'last_seen'   => $d->last_seen?->format('H:i:s'),
        ];
    }

    // POST /api/feed   {portion: kecil|sedang|besar}
    public function feed(Request $r)
    {
        $data = $r->validate(['portion' => 'required|in:kecil,sedang,besar']);
        $d = $this->device();

        if (!$d->isOnline()) {
            return response()->json(['message' => 'Perangkat offline'], 409);
        }

        $cmd = FeedingCommand::create([
            'device_id' => $d->id, 'feeding_type' => 'manual', 'portion' => $data['portion'],
        ]);
        return response()->json(['message' => 'Perintah dikirim', 'command_id' => $cmd->id], 201);
    }

    // ---- Jadwal ----
    public function schedules()
    {
        return FeedingSchedule::orderBy('feeding_time')->get();
    }

    private function rules(): array
    {
        return [
            'feeding_time' => 'required|date_format:H:i',
            'days_of_week' => ['required', 'regex:/^[1-7](,[1-7])*$/'],
            'portion'      => 'required|in:kecil,sedang,besar',
            'is_active'    => 'boolean',
        ];
    }

    public function storeSchedule(Request $r)
    {
        $data = $r->validate($this->rules());
        $data['device_id'] = $this->device()->id;
        return response()->json(FeedingSchedule::create($data), 201);
    }

    public function updateSchedule(Request $r, FeedingSchedule $schedule)
    {
        $rules = $this->rules();
        // PUT parsial (mis. hanya toggle is_active) diperbolehkan
        foreach ($rules as $k => $v) {
            $rules[$k] = is_array($v) ? array_merge(['sometimes'], $v) : 'sometimes|' . $v;
        }
        $schedule->update($r->validate($rules));
        return $schedule;
    }

    public function destroySchedule(FeedingSchedule $schedule)
    {
        $schedule->delete();
        return response()->noContent();
    }

    // GET /api/logs?date=2026-12-09   (date opsional)
    public function logs(Request $r)
    {
        $q = FeedingLog::orderByDesc('feeding_datetime');
        if ($r->filled('date')) {
            $q->whereDate('feeding_datetime', $r->query('date'));
        }
        return $q->limit(200)->get();
    }
}
