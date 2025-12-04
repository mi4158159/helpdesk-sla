<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Tiket Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Buat Tiket Gangguan Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama Pelanggan (Dummy)</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Contoh: Pak Budi" required>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="customer_address" class="form-control" placeholder="Contoh: Jl. Mawar No 1" required>
                </div>
                <div class="mb-3">
                    <label>Judul Keluhan</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Internet Mati Total / Kabel Putus" required>
                </div>
                <div class="mb-3">
                    <label>Prioritas (Menentukan SLA)</label>
                    <select name="priority" class="form-select" required>
                        <option value="Low">Low (Target 24 Jam)</option>
                        <option value="Medium">Medium (Target 12 Jam)</option>
                        <option value="High">High (Target 4 Jam - URGENT)</option>
                    </select>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Tiket</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>