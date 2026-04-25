@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-hand-holding-heart me-2"></i>Form Donasi
                    </h6>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Informasi Donasi</h5>
                        <p class="mb-2">Terima kasih atas niat baik Anda untuk berdonasi kepada Reece Farm. 
                        Donasi Anda akan sangat membantu pengembangan pertanian kami.</p>
                        <p class="mb-0"><strong>Minimum donasi: Rp 10.000</strong></p>
                    </div>

                    <form action="{{ route('donations.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="donor_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('donor_name') is-invalid @enderror" 
                                           id="donor_name" name="donor_name" value="{{ old('donor_name') }}" required>
                                    @error('donor_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="donor_email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('donor_email') is-invalid @enderror" 
                                           id="donor_email" name="donor_email" value="{{ old('donor_email') }}" required>
                                    @error('donor_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="donor_phone" class="form-label">Nomor Telepon (Opsional)</label>
                            <input type="tel" class="form-control @error('donor_phone') is-invalid @enderror" 
                                   id="donor_phone" name="donor_phone" value="{{ old('donor_phone') }}" 
                                   placeholder="08123456789">
                            @error('donor_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Donasi (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" 
                                       min="10000" step="1000" required>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Minimum donasi Rp 10.000</small>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Cepat:</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="10000">Rp 10.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="25000">Rp 25.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="50000">Rp 50.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="100000">Rp 100.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="250000">Rp 250.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="500000">Rp 500.000</button>
                                <button type="button" class="btn btn-outline-primary quick-amount" data-amount="1000000">Rp 1.000.000</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan (Opsional)</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="3" 
                                      placeholder="Tulis pesan atau doa Anda...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Maksimal 500 karakter</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_anonymous" id="is_anonymous" 
                                       value="1" @if(old('is_anonymous')) checked @endif>
                                <label class="form-check-label" for="is_anonymous">
                                    <i class="fas fa-user-secret me-1"></i>Sembunyikan identitas saya (Donasi anonim)
                                </label>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <h6><i class="fas fa-shield-alt me-2"></i>Keamanan Pembayaran</h6>
                            <p class="mb-2">Pembayaran Anda diproses melalui Midtrans, payment gateway yang terpercaya dan aman.</p>
                            <p class="mb-0">Metode pembayaran yang tersedia:</p>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li>Transfer Bank (BCA, BNI, BRI, Mandiri)</li>
                                        <li>E-Wallet (GoPay, OVO, DANA, ShopeePay)</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="mb-0">
                                        <li>Virtual Account</li>
                                        <li>Credit/Debit Card</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('donations.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-credit-card me-1"></i>Lanjut ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Quick amount buttons
    $('.quick-amount').click(function() {
        var amount = $(this).data('amount');
        $('#amount').val(amount);
        
        // Update button styles
        $('.quick-amount').removeClass('btn-primary').addClass('btn-outline-primary');
        $(this).removeClass('btn-outline-primary').addClass('btn-primary');
    });

    // Format amount input
    $('#amount').on('input', function() {
        var value = $(this).val();
        if (value < 10000) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Character counter for message
    $('#message').on('input', function() {
        var length = $(this).val().length;
        var remaining = 500 - length;
        if (remaining < 0) {
            $(this).val($(this).val().substring(0, 500));
            remaining = 0;
        }
    });
});
</script>
@endpush
