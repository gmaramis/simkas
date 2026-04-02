<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    private $client;
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.fonnte.api_key');
        $this->baseUrl = config('services.fonnte.base_url', 'https://api.fonnte.com');
    }

    /**
     * Send WhatsApp message
     */
    public function sendMessage($phone, $message)
    {
        try {
            $response = $this->client->post($this->baseUrl . '/send', [
                'headers' => [
                    'Authorization' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'target' => $phone,
                    'message' => $message,
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            
            if ($result['status']) {
                Log::info('WhatsApp message sent successfully', [
                    'phone' => $phone,
                    'message' => $message,
                    'response' => $result
                ]);
                return true;
            } else {
                Log::error('Failed to send WhatsApp message', [
                    'phone' => $phone,
                    'message' => $message,
                    'error' => $result['reason'] ?? 'Unknown error'
                ]);
                return false;
            }
        } catch (RequestException $e) {
            Log::error('WhatsApp API request failed', [
                'phone' => $phone,
                'message' => $message,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Kirim notifikasi WhatsApp ke gembala ketika ada pengajuan pengeluaran baru
     */
    public function sendExpenseRequestNotification($expenseRequest)
    {
        $phone = config('services.fonnte.head_pastor_phone');
        if (!$phone) {
            Log::warning('Nomor telepon gembala tidak dikonfigurasi (FONNTE_HEAD_PASTOR_PHONE)');
            return false;
        }

        $message = $this->buildExpenseRequestMessage($expenseRequest);
        return $this->sendMessage($phone, $message);
    }

    /**
     * Build pesan notifikasi pengajuan pengeluaran
     */
    private function buildExpenseRequestMessage($expenseRequest)
    {
        $req = $expenseRequest;
        $req->loadMissing(['user', 'pos']);

        return "🔔 *PENGAJUAN PENGELUARAN BARU - SIMKAS*\n\n" .
               "Ada pengajuan pengeluaran yang menunggu persetujuan Anda:\n\n" .
               "👤 *Pengaju:* " . $req->user->name . "\n" .
               "💰 *Jumlah:* Rp " . number_format((float) $req->amount, 0, ',', '.') . "\n" .
               "🏦 *POS:* " . $req->pos->name . "\n" .
               "📝 *Deskripsi:* " . $req->description . "\n" .
               "📅 *Tanggal:* " . $req->created_at->format('d M Y H:i') . "\n\n" .
               "Silakan login ke Simkas untuk menyetujui atau menolak pengajuan ini.";
    }

    /**
     * Send reimbursement notification to head pastor
     */
    public function sendReimbursementNotification($reimbursement)
    {
        $phone = config('services.fonnte.head_pastor_phone');
        if (!$phone) {
            Log::warning('Head pastor phone number not configured');
            return false;
        }

        $message = $this->buildReimbursementMessage($reimbursement);
        return $this->sendMessage($phone, $message);
    }

    /**
     * Send approval notification to user
     */
    public function sendApprovalNotification($reimbursement)
    {
        $phone = $reimbursement->user->phone;
        if (!$phone) {
            Log::warning('User phone number not found', ['user_id' => $reimbursement->user_id]);
            return false;
        }

        $message = $this->buildApprovalMessage($reimbursement);
        return $this->sendMessage($phone, $message);
    }

    /**
     * Send rejection notification to user
     */
    public function sendRejectionNotification($reimbursement)
    {
        $phone = $reimbursement->user->phone;
        if (!$phone) {
            Log::warning('User phone number not found', ['user_id' => $reimbursement->user_id]);
            return false;
        }

        $message = $this->buildRejectionMessage($reimbursement);
        return $this->sendMessage($phone, $message);
    }

    /**
     * Build reimbursement notification message
     */
    private function buildReimbursementMessage($reimbursement)
    {
        return "🔔 *NOTIFIKASI REIMBURSEMENT SIMKAS*\n\n" .
               "Ada reimbursement request baru yang perlu diproses:\n\n" .
               "👤 *User:* " . $reimbursement->user->name . "\n" .
               "💰 *Jumlah:* Rp " . number_format($reimbursement->amount, 0, ',', '.') . "\n" .
               "🏦 *POS:* " . $reimbursement->expenseRequest->pos->name . "\n" .
               "📝 *Deskripsi:* " . $reimbursement->expenseRequest->description . "\n" .
               "📅 *Tanggal:* " . $reimbursement->created_at->format('d M Y H:i') . "\n\n" .
               "Silakan login ke sistem untuk memproses reimbursement ini.\n\n" .
               "⏰ *Deadline:* 1 hari dari sekarang";
    }

    /**
     * Build approval notification message
     */
    private function buildApprovalMessage($reimbursement)
    {
        return "✅ *REIMBURSEMENT DISETUJUI*\n\n" .
               "Halo " . $reimbursement->user->name . ",\n\n" .
               "Reimbursement Anda telah disetujui:\n\n" .
               "💰 *Jumlah:* Rp " . number_format($reimbursement->amount, 0, ',', '.') . "\n" .
               "🏦 *POS:* " . $reimbursement->expenseRequest->pos->name . "\n" .
               "📝 *Deskripsi:* " . $reimbursement->expenseRequest->description . "\n" .
               "📅 *Disetujui:* " . $reimbursement->approved_at->format('d M Y H:i') . "\n\n" .
               "Dana akan segera dikembalikan sesuai prosedur gereja.\n\n" .
               "Terima kasih! 🙏";
    }

    /**
     * Build rejection notification message
     */
    private function buildRejectionMessage($reimbursement)
    {
        return "❌ *REIMBURSEMENT DITOLAK*\n\n" .
               "Halo " . $reimbursement->user->name . ",\n\n" .
               "Maaf, reimbursement Anda ditolak:\n\n" .
               "💰 *Jumlah:* Rp " . number_format($reimbursement->amount, 0, ',', '.') . "\n" .
               "🏦 *POS:* " . $reimbursement->expenseRequest->pos->name . "\n" .
               "📝 *Deskripsi:* " . $reimbursement->expenseRequest->description . "\n" .
               "📅 *Ditolak:* " . $reimbursement->approved_at->format('d M Y H:i') . "\n\n" .
               "📝 *Alasan:* " . ($reimbursement->notes ?: 'Tidak ada alasan yang diberikan') . "\n\n" .
               "Silakan hubungi gembala sidang untuk informasi lebih lanjut.\n\n" .
               "Terima kasih! 🙏";
    }
}

