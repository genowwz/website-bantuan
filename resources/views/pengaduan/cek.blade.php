<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Status Pengaduan</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-5">
    <h2>Cek Status Pengaduan</h2>

    <!-- Pesan error (kalau ada) -->
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('pengaduan.cekNomor') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="nomor_pengaduan" class="form-label">Masukkan Nomor Pengaduan</label>
        <input type="text" class="form-control" id="nomor_pengaduan" name="nomor_pengaduan" required>
      </div>
      <button type="submit" class="btn btn-primary">Cek</button>
    </form>
  </div>
</body>
</html>
