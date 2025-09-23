<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pengaduan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            width: 400px;
            text-align: center;
        }
        h2 {
            margin-bottom: 1rem;
        }
        input {
            padding: 12px;
            width: 100%;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 12px;
            width: 100%;
            background: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Cek Status Pengaduan</h2>

        <!-- tampilkan error kalau ada -->
        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form action="{{ route('pengaduan.check') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nomor_pengaduan" class="form-label">Masukkan Nomor Pengaduan</label>
                <input type="text" name="nomor_pengaduan" id="nomor_pengaduan" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Cek Status</button>
        </form>

    </div>
</body>
</html>
