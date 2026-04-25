@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-receipt me-2"></i>Detail Donasi
                    </h6>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>ID Transaksi:</strong></td>
                                    <td>{{ $donation->transaction_id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Donatur:</strong></td>
                                    <td>
                                        @if($donation->is_anonymous)
                                            <span class="badge bg-secondary">Anonim</span>
                                        @else
                                            {{ $donation->donor_name }}
                                        @endif
                                    </td>
                                </tr>
                                @if(!$donation->is_anonymous)
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $donation->donor_email }}</td>
                                    </tr>
                                    @if($donation->donor_phone)
                                        <tr>
                                            <td><strong>Telepon:</strong></td>
                                            <td>{{ $donation->donor_phone }}</td>
                                        </tr>
                                    @endif
                                @endif
                                <tr>
                                    <td><strong>Jumlah Donasi:</strong></td>
                                    <td class="text-success fw-bold fs-5">{{ $donation->formatted_amount }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @switch($donation->status)
                                            @case('success')
                                                <span class="badge bg-success">{{ $donation->status_label }}</span>
                                                @break
                                            @case('pending')
                                                <span class="badge bg-warning">{{ $donation->status_label }}</span>
                                                @break
                                            @case('failed')
                                                <span class="badge bg-danger">{{ $donation->status_label }}</span>
                                                @break
                                            @case('expired')
                                                <span class="badge bg-secondary">{{ $donation->status_label }}</span>
                                                @break
                                            @default
                                                <span class="badge bg-info">{{ $donation->status_label }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                                @if($donation->payment_type)
                                    <tr>
                                        <td><strong>Metode Pembayaran:</strong></td>
                                        <td>{{ ucfirst($donation->payment_type) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td><strong>Tanggal Donasi:</strong></td>
                                    <td>{{ $donation->created_at->format('d F Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($donation->message)
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-comment me-2"></i>Pesan dari Donatur
                                        </h6>
                                        <p class="card-text">{{ $donation->message }}</p>
                                    </div>
                                </div>
                            @endif

                            <div class="card mt-3">
                                <div class="card-body text-center">
                                    <i class="fas fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                                    <h5>Terima Kasih!</h5>
                                    <p class="text-muted">Donasi Anda sangat berarti untuk kemajuan Reece Farm</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('donations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Donasi
                        </a>
                        
                        @if($donation->status === 'success')
                            <button onclick="window.print()" class="btn btn-outline-primary">
                                <i class="fas fa-print me-1"></i>Cetak Bukti
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .btn, .no-print {
            display: none !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>
@endpush
