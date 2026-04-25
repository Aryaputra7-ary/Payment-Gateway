<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::where('status', 'success')
            ->when(!request()->is_anonymous, function($query) {
                $query->where('is_anonymous', false);
            })
            ->latest()
            ->paginate(10);

        $totalDonations = Donation::where('status', 'success')->sum('amount');
        $donorCount = Donation::where('status', 'success')->distinct('donor_email')->count();

        return view('donations.index', compact('donations', 'totalDonations', 'donorCount'));
    }

    public function create()
    {
        return view('donations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:10000',
            'message' => 'nullable|string|max:500',
            'is_anonymous' => 'boolean',
        ]);

        $transactionId = 'DON-' . time() . '-' . Str::random(4);

        $donation = Donation::create([
            'donor_name' => $request->donor_name,
            'donor_email' => $request->donor_email,
            'donor_phone' => $request->donor_phone,
            'amount' => $request->amount,
            'transaction_id' => $transactionId,
            'message' => $request->message,
            'is_anonymous' => $request->boolean('is_anonymous', false),
        ]);

        try {
            $midtransService = app(\App\Services\MidtransService::class);
            $paymentUrl = $midtransService->createTransaction($donation);

            return redirect()->away($paymentUrl);
        } catch (\Exception $e) {
            $donation->update(['status' => 'failed']);
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        }
    }

    public function show(Donation $donation)
    {
        return view('donations.show', compact('donation'));
    }

    public function callback(Request $request)
    {
        try {
            $midtransService = app(\App\Services\MidtransService::class);
            $notification = $midtransService->handleNotification($request);

            if ($notification) {
                return response('OK', 200);
            }

            return response('Invalid signature', 400);
        } catch (\Exception $e) {
            return response('Error processing callback', 500);
        }
    }

    public function redirect(Request $request)
    {
        $allParams = $request->query();
        $transactionId = $request->query('order_id');
        $statusCode = $request->query('status_code');
        $transactionStatus = $request->query('transaction_status');
        $action = $request->query('action');
        
        \Log::info('=== DONATION REDIRECT DEBUG ===');
        \Log::info('Full URL: ' . $request->fullUrl());
        \Log::info('All parameters: ' . json_encode($allParams));
        \Log::info('order_id: ' . $transactionId);
        \Log::info('status_code: ' . $statusCode);
        \Log::info('transaction_status: ' . $transactionStatus);
        \Log::info('action: ' . $action);
        
        if (!$transactionId) {
            \Log::error('No order_id provided in redirect');
            return redirect()->route('donations.create')
                ->with('error', 'Parameter transaksi tidak lengkap.');
        }

        $donation = Donation::where('transaction_id', $transactionId)->first();

        if (!$donation) {
            \Log::error('Donation not found for transaction_id: ' . $transactionId);
            return redirect()->route('donations.create')
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        try {
            // Jika user menekan "back" atau "cancel", arahkan ke form donasi
            if ($action === 'back' || $action === 'cancel') {
                \Log::info('User cancelled or went back from payment');
                return redirect()->route('donations.create')
                    ->with('info', 'Anda telah membatalkan proses pembayaran.');
            }

            // Jika status_code menunjukkan error
            if ($statusCode && $statusCode !== '200' && $statusCode !== '201') {
                \Log::warning('Payment failed with status code: ' . $statusCode);
                return redirect()->route('donations.create')
                    ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
            }

            // Cek status transaksi ke Midtrans
            $midtransService = app(\App\Services\MidtransService::class);
            $status = $midtransService->checkTransactionStatus($transactionId);

            \Log::info('Transaction status from Midtrans: ' . json_encode($status));

            $donation->update([
                'status' => $status['transaction_status'],
                'payment_type' => $status['payment_type'] ?? null,
            ]);

            if ($status['transaction_status'] === 'success' || $status['transaction_status'] === 'settlement') {
                return redirect()->route('donations.show', $donation)
                    ->with('success', 'Terima kasih atas donasi Anda!');
            } elseif ($status['transaction_status'] === 'pending') {
                return redirect()->route('donations.create')
                    ->with('info', 'Pembayaran sedang diproses. Silakan cek kembali status pembayaran Anda.');
            } else {
                return redirect()->route('donations.create')
                    ->with('error', 'Pembayaran tidak berhasil. Status: ' . $status['transaction_status']);
            }
        } catch (\Exception $e) {
            \Log::error('Error checking transaction status: ' . $e->getMessage());
            return redirect()->route('donations.create')
                ->with('error', 'Terjadi kesalahan saat memeriksa status pembayaran.');
        }
    }
}
