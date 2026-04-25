@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-hand-holding-heart me-2"></i>Halaman Donasi Reece Farm
                    </h6>
                    <a href="{{ route('donations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Buat Donasi
                    </a>
                </div>
                <div class="card-body">
                    <!-- Statistik Donasi -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">Rp {{ number_format($totalDonations, 0, ',', '.') }}</h4>
                                            <p class="mb-0">Total Donasi</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-donate fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ $donorCount }}</h4>
                                            <p class="mb-0">Total Donatur</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ $donations->count() }}</h4>
                                            <p class="mb-0">Transaksi Berhasil</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tentang Donasi -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Tentang Donasi Reece Farm</h5>
                        <p class="mb-2">Reece Farm adalah pertanian yang berkomitmen untuk menghasilkan produk pertanian berkualitas tinggi. 
                        Dukungan Anda melalui donasi akan membantu kami:</p>
                        <ul class="mb-0">
                            <li>Mengembangkan infrastruktur pertanian modern</li>
                            <li>Menyediakan bibit unggul berkualitas</li>
                            <li>Meningkatkan kesejahteraan petani lokal</li>
                            <li>Melakukan inovasi teknologi pertanian</li>
                        </ul>
                    </div>

                    <!-- Filter Tampilkan Anonymous -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <form method="GET" action="{{ route('donations.index') }}">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" id="is_anonymous" 
                                           value="1" @if(request()->is_anonymous) checked @endif>
                                    <label class="form-check-label" for="is_anonymous">
                                        Tampilkan donasi anonim
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-sm btn-outline-primary mt-2">Filter</button>
                            </form>
                        </div>
                    </div>

                    <!-- Daftar Donasi -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="donationsTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Donatur</th>
                                    <th>Email</th>
                                    <th>Jumlah</th>
                                    <th>Pesan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($donations as $index => $donation)
                                    <tr>
                                        <td>{{ $donations->firstItem() + $index }}</td>
                                        <td>
                                            @if($donation->is_anonymous)
                                                <span class="badge bg-secondary">Anonim</span>
                                            @else
                                                {{ $donation->donor_name }}
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$donation->is_anonymous)
                                                {{ $donation->donor_email }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-success fw-bold">{{ $donation->formatted_amount }}</td>
                                        <td>{{ $donation->message ? Str::limit($donation->message, 50) : '-' }}</td>
                                        <td>{{ $donation->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $donation->status_label }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada donasi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $donations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#donationsTable').DataTable({
            "responsive": true,
            "pageLength": 10,
            "ordering": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/id/id.json"
            }
        });
    });
</script>
@endpush
