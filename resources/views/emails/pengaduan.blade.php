<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Notifikasi Pengaduan</title>
</head>
<body>
    <h2>Halo, {{ $data['nama'] }}</h2>

    <p>Terima kasih telah mengirimkan pengaduan melalui Website Bantuan Hukum.</p>

    <p>
        <strong>Nomor Pengaduan:</strong> {{ $data['nomor_pengaduan'] }} <br>
        <strong>Status:</strong> {{ ucfirst($data['status']) }} <br>
    </p>

    <p>
        <strong>Deskripsi Masalah:</strong><br>
        {{ $data['deskripsi_masalah'] }}
    </p>

    <p>Kami akan segera memproses pengaduan Anda.</p>

    <br>
    <p>Salam,</p>
    <p><strong>Website Bantuan Hukum</strong></p>
</body>
</html>
