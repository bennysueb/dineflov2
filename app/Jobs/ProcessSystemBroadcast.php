<?php

namespace App\Jobs;

use App\Models\SystemBroadcast;
use App\Models\User;
use App\Models\SystemBroadcastLog;
use App\Settings\GeneralSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProcessSystemBroadcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $broadcast;

    /**
     * Create a new job instance.
     */
    public function __construct(SystemBroadcast $broadcast)
    {
        $this->broadcast = $broadcast;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->broadcast->status === 'sent') {
            return;
        }

        $this->broadcast->update(['status' => 'sending']);

        // Find all restaurant owners
        $owners = User::role('restaurant_owner')->get();

        $total = $owners->count();
        $this->broadcast->update(['total_recipients' => $total]);

        $success = 0;
        $failure = 0;

        // Load platform WA settings
        $settings     = app(GeneralSettings::class);
        $waActive     = $settings->platform_wa_is_active ?? false;
        $waProvider   = $settings->platform_wa_provider ?? 'fonnte';

        $channel = $this->broadcast->channel; // 'email', 'whatsapp', 'both'

        foreach ($owners as $owner) {
            $emailSent   = true; // default sukses jika tidak perlu kirim
            $waSent      = true; // default sukses jika tidak perlu kirim

            try {
                // ── Kirim Email ───────────────────────────────────────────
                if (in_array($channel, ['email', 'both'])) {
                    if ($owner->email) {
                        Mail::to($owner->email)->send(
                            new \App\Mail\SystemBroadcastEmail($this->broadcast, $owner)
                        );
                        $emailSent = true;
                    }
                }

                // ── Kirim WhatsApp ────────────────────────────────────────
                if (in_array($channel, ['whatsapp', 'both'])) {
                    $waMessage = $this->broadcast->wa_message;

                    if ($waActive && $waMessage && $owner->phone) {
                        $cleanPhone = $this->normalizePhone($owner->phone);

                        if ($cleanPhone) {
                            $waSent = $this->sendWhatsApp($waProvider, $settings, $cleanPhone, $waMessage);

                            if (!$waSent) {
                                Log::warning('System Broadcast WA failed', [
                                    'provider' => $waProvider,
                                    'user_id'  => $owner->id,
                                    'phone'    => $cleanPhone,
                                ]);
                            }
                        } else {
                            // Nomor tidak valid, skip WA
                            Log::info("System Broadcast: User {$owner->id} tidak punya nomor WA valid, di-skip.");
                        }
                    }
                    // Jika WA tidak aktif / no message: di-skip, bukan failure
                }

                // Sukses jika setidaknya satu kanal berhasil
                $overallSuccess = $emailSent && $waSent;

                SystemBroadcastLog::create([
                    'system_broadcast_id' => $this->broadcast->id,
                    'user_id'             => $owner->id,
                    'status'              => $overallSuccess ? 'sent' : 'failed',
                    'sent_at'             => now(),
                ]);

                $overallSuccess ? $success++ : $failure++;

            } catch (\Exception $e) {
                SystemBroadcastLog::create([
                    'system_broadcast_id' => $this->broadcast->id,
                    'user_id'             => $owner->id,
                    'status'              => 'failed',
                    'error_message'       => $e->getMessage(),
                ]);

                $failure++;
            }
        }

        $this->broadcast->update([
            'status'          => 'sent',
            'sent_at'         => now(),
            'success_count'   => $success,
            'failure_count'   => $failure,
        ]);
    }

    /**
     * Kirim pesan WA via provider yang dipilih.
     * Tambah provider baru cukup dengan menambah case baru di match().
     */
    protected function sendWhatsApp(string $provider, $settings, string $phone, string $message): bool
    {
        try {
            return match ($provider) {

                'fonnte' => (function () use ($settings, $phone, $message) {
                    if (!$settings->platform_fonnte_api_key) {
                        Log::warning('System Broadcast: Fonnte API Key belum diisi di settings.');
                        return false;
                    }
                    $res  = Http::withHeaders(['Authorization' => $settings->platform_fonnte_api_key])
                        ->post('https://api.fonnte.com/send', ['target' => $phone, 'message' => $message]);
                    $body = $res->json();
                    return $res->successful() && ($body['status'] ?? true) !== false;
                })(),

                'watzap' => (function () use ($settings, $phone, $message) {
                    if (!$settings->platform_watzap_api_key || !$settings->platform_watzap_number_key) {
                        Log::warning('System Broadcast: API Key atau Number Key Watzap.id belum diisi.');
                        return false;
                    }
                    $res  = Http::post('https://api.watzap.id/v1/send_message', [
                        'api_key'    => $settings->platform_watzap_api_key,
                        'number_key' => $settings->platform_watzap_number_key,
                        'phone_no'   => $phone,
                        'message'    => $message,
                    ]);
                    $body = $res->json();
                    return $res->successful() && ($body['status'] ?? true) !== false;
                })(),

                'watsap' => (function () use ($settings, $phone, $message) {
                    if (!$settings->platform_watsap_api_key || !$settings->platform_watsap_id_device) {
                        Log::warning('System Broadcast: API Key atau ID Device Watsap.id belum diisi.');
                        return false;
                    }
                    $res  = Http::withHeaders(['Content-Type' => 'application/json'])
                        ->post('https://api.watsap.id/send-message', [
                            'api-key'   => $settings->platform_watsap_api_key,
                            'id_device' => $settings->platform_watsap_id_device,
                            'no_hp'     => $phone,
                            'pesan'     => $message,
                        ]);
                    $body = $res->json();
                    $code = (int) ($body['kode'] ?? $body['code'] ?? 0);
                    if ($code !== 200) {
                        Log::warning('System Broadcast Watsap.id failed', [
                            'kode'  => $code,
                            'phone' => $phone,
                            'body'  => $body,
                        ]);
                        return false;
                    }
                    return true;
                })(),

                // ── Tambahkan provider baru di sini ──────────────────────
                // 'wablas' => (function () use ($settings, $phone, $message) {
                //     $res = Http::withHeaders(['token' => $settings->platform_wablas_api_key])
                //         ->post('https://app.wablas.com/api/send-message', [
                //             'phone'   => $phone,
                //             'message' => $message,
                //             'secret'  => $settings->platform_wablas_api_key,
                //             'type'    => 'text',
                //         ]);
                //     return $res->successful() && ($res->json('status') === true);
                // })(),

                default => (function () use ($provider) {
                    Log::error("System Broadcast: Provider WA '{$provider}' tidak dikenali.");
                    return false;
                })(),
            };
        } catch (\Exception $e) {
            Log::error("System Broadcast WA Exception [{$provider}]: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Normalkan nomor telepon ke format 628xxx
     */
    protected function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) return null;

        $clean = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($clean, '08')) {
            $clean = '62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8') && strlen($clean) >= 9) {
            $clean = '62' . $clean;
        }

        // Validasi minimal panjang nomor Indonesia
        if (strlen($clean) < 10 || !str_starts_with($clean, '62')) {
            return null;
        }

        return $clean;
    }
}
