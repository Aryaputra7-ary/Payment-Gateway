<?php

namespace App\Services;

use App\Models\Donation;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        $this->configureMidtrans();
    }

    private function configureMidtrans()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.environment') === 'production';
        Config::$isSanitized = true;
        Config::$is3ds = true;
        
        // Force override APP_URL for Midtrans
        $_ENV['APP_URL'] = 'http://localhost:8000';
        $_SERVER['APP_URL'] = 'http://localhost:8000';
    }

    public function createTransaction(Donation $donation)
    {
        $payload = [
            'transaction_details' => [
                'order_id' => $donation->transaction_id,
                'gross_amount' => (int) $donation->amount,
            ],
            'customer_details' => [
                'first_name' => $donation->donor_name,
                'email' => $donation->donor_email,
                'phone' => $donation->donor_phone ?? null,
            ],
            'item_details' => [
                [
                    'id' => 'DONATION-' . $donation->id,
                    'price' => (int) $donation->amount,
                    'quantity' => 1,
                    'name' => 'Donasi untuk Reece Farm',
                    'category' => 'Donation',
                ],
            ],
            'enabled_payments' => [
                'credit_card',
                'gopay',
                'shopeepay',
                'other_va',
                'bca_va',
                'bni_va',
                'bri_va',
                'cimb_va',
                'permata_va',
            ],
            'finish_redirect_url' => 'http://localhost:8000/midtrans-redirect?order_id=' . $donation->transaction_id,
            'error_redirect_url' => 'http://localhost:8000/midtrans-redirect?order_id=' . $donation->transaction_id,
            'pending_redirect_url' => 'http://localhost:8000/midtrans-redirect?order_id=' . $donation->transaction_id,
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($payload);
            
            // Build the redirect URL based on environment
            $baseUrl = config('services.midtrans.environment') === 'production' 
                ? 'https://app.midtrans.com/snap/v2/vtweb/'
                : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/';
            
            $paymentUrl = $baseUrl . $snapToken;
            
            return $paymentUrl;
        } catch (\Exception $e) {
            \Log::error('Midtrans Error: ' . $e->getMessage());
            \Log::error('Config: ' . json_encode(config('services.midtrans')));
            throw new \Exception('Gagal membuat transaksi Midtrans: ' . $e->getMessage());
        }
    }

    public function checkTransactionStatus($transactionId)
    {
        try {
            $status = Transaction::status($transactionId);
            
            return [
                'transaction_status' => $status->transaction_status,
                'payment_type' => $status->payment_type ?? null,
                'transaction_time' => $status->transaction_time ?? null,
                'settlement_time' => $status->settlement_time ?? null,
                'gross_amount' => $status->gross_amount ?? null,
            ];
        } catch (\Exception $e) {
            \Log::error('Midtrans Status Check Error: ' . $e->getMessage());
            throw new \Exception('Gagal memeriksa status transaksi: ' . $e->getMessage());
        }
    }

    public function handleNotification($request)
    {
        try {
            $notification = new Notification();
            
            $transactionId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status ?? null;

            $donation = Donation::where('transaction_id', $transactionId)->first();
            
            if (!$donation) {
                \Log::error('Donation not found for transaction: ' . $transactionId);
                return false;
            }

            // Validate signature
            if (!$this->validateSignature($notification)) {
                \Log::error('Invalid signature for transaction: ' . $transactionId);
                return false;
            }

            // Update donation status based on transaction status
            $status = $this->mapTransactionStatus($transactionStatus, $fraudStatus);
            
            $donation->update([
                'status' => $status,
                'payment_type' => $paymentType,
            ]);

            \Log::info('Donation updated: ' . $donation->transaction_id . ' - Status: ' . $status);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    private function validateSignature($notification)
    {
        $serverKey = config('services.midtrans.server_key');
        $orderId = $notification->order_id;
        $statusCode = $notification->status_code;
        $grossAmount = $notification->gross_amount;
        $signatureKey = $notification->signature_key;

        $calculatedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return $signatureKey === $calculatedSignature;
    }

    private function mapTransactionStatus($transactionStatus, $fraudStatus)
    {
        switch ($transactionStatus) {
            case 'capture':
                return ($fraudStatus === 'challenge') ? 'challenge' : 'success';
            case 'settlement':
                return 'success';
            case 'pending':
                return 'pending';
            case 'deny':
                return 'failed';
            case 'expire':
                return 'expired';
            case 'cancel':
                return 'failed';
            default:
                return 'pending';
        }
    }

    public function cancelTransaction($transactionId)
    {
        try {
            Transaction::cancel($transactionId);
            return true;
        } catch (\Exception $e) {
            \Log::error('Midtrans Cancel Error: ' . $e->getMessage());
            return false;
        }
    }
}
