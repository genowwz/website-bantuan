<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pengaduan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-2xl">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Status Pengaduan</h2>

        @if(isset($error))
            <div class="p-3 bg-red-100 border border-red-300 text-red-800 rounded">
                {{ $error }}
            </div>
        @else
            <div class="border rounded-lg p-5 shadow-sm bg-gray-50">
                <p class="mb-2"><strong>Nomor Pengaduan:</strong> 
                    <span class="text-blue-600 font-semibold">{{ $pengaduan->nomor_pengaduan }}</span>
                </p>
                <p class="mb-2"><strong>Nama:</strong> {{ $pengaduan->nama }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $pengaduan->email }}</p>
                <p class="mb-2"><strong>Jabatan:</strong> {{ $pengaduan->jabatan }}</p>
                <p class="mb-2"><strong>No HP:</strong> {{ $pengaduan->no_hp }}</p>
                <p class="mb-2"><strong>NIP:</strong> {{ $pengaduan->nip }}</p>
                <p class="mb-2"><strong>Deskripsi Masalah:</strong><br>{{ $pengaduan->deskripsi_masalah }}</p>
                <p class="mb-2"><strong>Status:</strong> 
                    <span class="px-3 py-1 rounded-full text-sm 
                        {{ $pengaduan->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : 
                           ($pengaduan->status === 'proses' ? 'bg-blue-200 text-blue-800' : 'bg-green-200 text-green-800') }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </p>

                @if($pengaduan->file_path)
                    <p class="mt-3"><strong>Lampiran:</strong> 
                        <a href="{{ Storage::url($pengaduan->file_path) }}" target="_blank" 
                           class="text-blue-600 hover:underline">Lihat Berkas</a>
                    </p>
                @endif
            </div>
        @endif
    </div>

</body>
</html>
