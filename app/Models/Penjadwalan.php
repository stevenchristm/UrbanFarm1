<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjadwalan extends Model
{
    use HasFactory;
    
    /**
     * Properti dinamis yang digunakan di controller
     */
    public $hariKe;
    public $daftar_tugas_hari_ini;

    // Tambahkan baris di bawah ini
    protected $fillable = [
        'user_id',
        'nama_lahan',
        'nama_tanaman',
        'tanggal_tanam',
        'durasi_panen'
    ];

    public function details()
    {
        return $this->hasMany(PenjadwalanDetail::class, 'penjadwalan_id');
    }

    public function space()
    {
        // Sesuaikan 'id_space' dengan nama kolom foreign key di tabel penjadwalans Anda
        return $this->belongsTo(Space::class, 'id_space');
    }

    public function getDurasiPanenSync()
    {
        $katalog = \App\Models\KatalogTanaman::where('nama_tanaman', $this->nama_tanaman)->first();
        if ($katalog) {
            $cacheKey = 'ai_lifecycle_tanaman_' . $katalog->id_tanaman;
            $aiLifecycle = \Illuminate\Support\Facades\Cache::get($cacheKey);
            
            if ($aiLifecycle && isset($aiLifecycle['total_days'])) {
                if ($this->durasi_panen != $aiLifecycle['total_days']) {
                    $this->update(['durasi_panen' => $aiLifecycle['total_days']]);
                }
                return $aiLifecycle['total_days'];
            }
            
            if (!$this->durasi_panen || $this->durasi_panen == 90) {
                // Fetch synchronous
                $groqKey = config('services.groq.key') ?: env('GROQ_API_KEY');
                $prompt = "Buatkan siklus hidup (lifecycle) yang akurat dan realistis untuk tanaman {$katalog->nama_tanaman}. 
                Format WAJIB JSON persis seperti ini:
                {
                    \"plant\": \"{$katalog->nama_tanaman}\",
                    \"total_days\": [total durasi panen dalam hari, HARUS BERUPA ANGKA BULAT/INTEGER tunggal, BUKAN range],
                    \"stages\": [
                        {\"phase\": \"Perkecambahan\", \"days\": [durasi fase ini, HARUS ANGKA BULAT/INTEGER tunggal (contoh: 14), DILARANG MENGGUNAKAN RANGE seperti 7-14]},
                        {\"phase\": \"Vegetatif\", \"days\": [durasi fase ini, HARUS ANGKA BULAT/INTEGER tunggal, BUKAN range]},
                        {\"phase\": \"Pembungaan/Pembuahan\", \"days\": [durasi fase ini, HARUS ANGKA BULAT/INTEGER tunggal, BUKAN range]},
                        {\"phase\": \"Pemanenan\", \"days\": [durasi fase ini, HARUS ANGKA BULAT/INTEGER tunggal, BUKAN range]}
                    ]
                }
                Hanya kembalikan JSON object murni tanpa markdown blocks.";

                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders(['Authorization' => 'Bearer ' . $groqKey])
                    ->timeout(30)
                    ->post("https://api.groq.com/openai/v1/chat/completions", [
                        "model" => "llama-3.3-70b-versatile",
                        "messages" => [["role" => "user", "content" => $prompt]],
                        "temperature" => 0.5
                    ]);

                if ($response->successful()) {
                    $jsonText = preg_replace('/```json\s*|```/', '', $response->json()['choices'][0]['message']['content'] ?? '');
                    // Fix unquoted ranges like "days": 14-28
                    $jsonText = preg_replace('/:\s*(\d+)\s*-\s*(\d+)/', ': $2', $jsonText);
                    $aiLifecycle = json_decode(trim($jsonText), true);
                    
                    if ($aiLifecycle) {
                        \Illuminate\Support\Facades\Cache::put($cacheKey, $aiLifecycle, 60*24*30);
                    }
                    if (isset($aiLifecycle['total_days'])) {
                        $this->update(['durasi_panen' => $aiLifecycle['total_days']]);
                        return $aiLifecycle['total_days'];
                    }
                }
            }
            return $katalog->estimasi_hari_panen ?: ($this->durasi_panen ?: 90);
        }

        return $this->durasi_panen ?: 90;
    }

    public function getOrCreateTugasHariIni($hariKe)
    {
        $details = $this->details()->where('hari_ke', $hariKe)->get();
        if ($details->isNotEmpty()) {
            return $details;
        }

        // GUNAKAN AI GROQ
        $katalog = \App\Models\KatalogTanaman::where('nama_tanaman', $this->nama_tanaman)->first();
        $currentPhase = "Fase Aktif";
        if ($katalog) {
            $cacheKey = 'ai_lifecycle_tanaman_' . $katalog->id_tanaman;
            $aiLifecycle = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($aiLifecycle && isset($aiLifecycle['stages'])) {
                $daysAcc = 0;
                foreach ($aiLifecycle['stages'] as $stage) {
                    $daysAcc += $stage['days'] ?? 0;
                    if ($hariKe <= $daysAcc) {
                        $currentPhase = $stage['phase'] ?? "Fase Aktif";
                        break;
                    }
                }
                if ($hariKe > $daysAcc) {
                    $lastStage = end($aiLifecycle['stages']);
                    $currentPhase = $lastStage['phase'] ?? "Pemanenan";
                }
            }
        }

        $groqKey = config('services.groq.key') ?: env('GROQ_API_KEY');
        if ($groqKey) {
            $promptTasks = "Tanaman {$this->nama_tanaman} saat ini berada di hari ke-{$hariKe} (Fase: {$currentPhase}). 
            Buatkan tepat 3 tugas perawatan spesifik hari ini.
            Format WAJIB JSON array murni tanpa markdown blocks, contoh:
            [
                {\"kegiatan\": \"Siram Pagi\", \"deskripsi\": \"...\", \"kategori\": \"Penyiraman\", \"alat_bahan\": [\"Air\", \"Selang\"]},
                {\"kegiatan\": \"Cek Hama Daun\", \"deskripsi\": \"...\", \"kategori\": \"Lainnya\", \"alat_bahan\": []},
                {\"kegiatan\": \"Pemupukan\", \"deskripsi\": \"...\", \"kategori\": \"Pemupukan\", \"alat_bahan\": [\"Pupuk\"]}
            ]";

            $responseTasks = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->withHeaders(['Authorization' => 'Bearer ' . $groqKey])
                ->timeout(30)
                ->post("https://api.groq.com/openai/v1/chat/completions", [
                    "model" => "llama-3.3-70b-versatile",
                    "messages" => [["role" => "user", "content" => $promptTasks]],
                    "temperature" => 0.5
                ]);

            if ($responseTasks->successful()) {
                $jsonText = preg_replace('/```json\s*|```/', '', $responseTasks->json()['choices'][0]['message']['content'] ?? '');
                $aiTasks = json_decode(trim($jsonText), true);

                if (is_array($aiTasks) && count($aiTasks) > 0) {
                    $newDetails = collect();
                    foreach ($aiTasks as $idx => $t) {
                        $newDetail = $this->details()->create([
                            'hari_ke' => $hariKe,
                            'kegiatan' => $t['kegiatan'] ?? 'Tugas AI',
                            'deskripsi' => $t['deskripsi'] ?? '',
                            'kategori' => $t['kategori'] ?? 'Lainnya',
                            'fase' => $currentPhase,
                            'alat_bahan' => is_array($t['alat_bahan'] ?? null) ? json_encode($t['alat_bahan']) : null
                        ]);
                        $newDetails->push($newDetail);
                    }
                    return $newDetails;
                }
            }
        }

        return collect(); // Empty if failed
    }
}