<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Tiket SLA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS KHUSUS PRINT (Biar Laporan Rapi) -->
    <style>
        @media print {
            /* Sembunyikan tombol, form cari, alert, dan kolom aksi saat nge-print */
            .no-print, .btn, .alert {
                display: none !important;
            }
            /* Pastikan warna background (merah/hijau) tetap tercetak */
            body {
                -webkit-print-color-adjust: exact;
                background-color: white !important;
            }
            /* Judul Laporan saat Print */
            h2::before {
                content: "Laporan Harian - ";
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-network-wired text-primary"></i> Monitoring Gangguan ISP</h2>
        <!-- Tombol Tambah (Hilang pas Print) -->
        <a href="{{ route('tickets.create') }}" class="btn btn-primary no-print"><i class="fas fa-plus"></i> Buat Tiket Baru</a>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Kartu Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tiket Telat (SLA Breached)</h5>
                    <h2 class="fw-bold">{{ $tickets->where('is_overdue', true)->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tiket Open/Progress</h5>
                    <h2 class="fw-bold">{{ $tickets->where('status', '!=', 'Done')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tiket Selesai</h5>
                    <h2 class="fw-bold">{{ $tickets->where('status', 'Done')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- FITUR BARU: Form Pencarian & Filter & Print -->
    <div class="card mb-4 shadow-sm no-print">
        <div class="card-body">
            <form action="{{ route('tickets.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari Nama Pelanggan / Masalah..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="Done" {{ request('status') == 'Done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-search"></i> Filter</button>
                </div>
                 <div class="col-md-3 text-end">
                    <!-- Tombol Print -->
                    <button type="button" onclick="window.print()" class="btn btn-dark w-100"><i class="fas fa-print"></i> Cetak Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Masalah</th>
                            <th>Prioritas</th>
                            <th>Deadline (SLA)</th>
                            <th>Status Waktu</th>
                            <th>Status Tiket</th>
                            <th class="no-print">Aksi</th> <!-- Kolom Aksi hilang pas print -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                        <tr class="{{ $ticket->is_overdue ? 'table-danger border-danger' : '' }}">
                            <td>
                                <strong>{{ $ticket->customer_name }}</strong><br>
                                <small class="text-muted"><i class="fas fa-map-marker-alt"></i> {{ $ticket->customer_address }}</small>
                            </td>
                            <td>{{ $ticket->title }}</td>
                            <td>
                                @if($ticket->priority == 'High')
                                    <span class="badge bg-danger">HIGH</span>
                                @elseif($ticket->priority == 'Medium')
                                    <span class="badge bg-warning text-dark">MEDIUM</span>
                                @else
                                    <span class="badge bg-info">LOW</span>
                                @endif
                            </td>
                            <td>
                                {{ $ticket->deadline_at->format('d M H:i') }}
                            </td>
                            <td>
                                @if($ticket->status == 'Done')
                                    <span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Selesai</span>
                                @elseif($ticket->is_overdue)
                                    <span class="fw-bold text-danger"><i class="fas fa-exclamation-triangle"></i> OVERDUE!</span>
                                    <br><small>{{ $ticket->time_remaining }}</small>
                                @else
                                    <span class="text-primary">{{ $ticket->time_remaining }}</span>
                                @endif
                            </td>
                            <td>
                                @if($ticket->status == 'Open')
                                    <span class="badge bg-secondary">OPEN</span>
                                @elseif($ticket->status == 'Done')
                                    <span class="badge bg-success">DONE</span>
                                @endif
                            </td>
                            
                            <!-- Aksi (Hilang Pas Print) -->
                            <td class="no-print">
                                <div class="d-flex gap-1">
                                    @if($ticket->status != 'Done')
                                        <form action="{{ route('tickets.done', $ticket->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-success" onclick="return confirm('Yakin sudah selesai?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled><i class="fas fa-check"></i></button>
                                    @endif

                                    <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <span class="text-muted">Data tidak ditemukan.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>