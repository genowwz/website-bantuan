<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Layanan Pengaduan Bantuan Hukum Online</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F4E8;
        }
        .main-hero-section {
            background-color: #F8F4E8;
            background-image: linear-gradient(to bottom, #F8F4E8 0%, #EFEBE0 100%);
        }
        .text-custom-dark-green {
            color: #1A3A35;
        }
        .bg-custom-dark-green {
            background-color: #1A3A35;
        }
        .btn-outline {
            border: 1px solid #1A3A3A;
            color: #1A3A3A;
            background-color: transparent;
        }
        .rounded-lg {
            border-radius: 0.5rem;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: #fefefe;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 600px;
            position: relative;
        }
        .close-btn {
            color: #aaa;
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Header/Navigation Section -->
    <header class="py-6 bg-[#F8F4E8]">
        <nav class="container mx-auto px-8 md:px-16 lg:px-24 flex justify-between items-center">
            <div class="text-2xl font-bold text-custom-dark-green">
                Logo Pengaduan
            </div>
            <ul class="flex space-x-8 text-custom-dark-green font-medium text-lg">
                <li><a href="#" class="hover:underline">Beranda</a></li>
                <li><a href="#ajukan-pengaduan" class="hover:underline">Buat Pengaduan</a></li>
                <li><a href="#cek-status" class="hover:underline">Cek Status</a></li>
                <li><a href="#" class="hover:underline">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="main-hero-section relative py-16 h-screen">
        <div class="container mx-auto px-8 md:px-16 lg:px-24 flex flex-col lg:flex-row items-center justify-between">
            <div class="lg:w-1/2 text-center lg:text-left mb-10 lg:mb-0">
                <h1 class="text-4xl md:text-5xl font-extrabold text-custom-dark-green leading-tight mb-4">
                    Layanan Pengaduan <br> Bantuan Hukum Online
                </h1>
                <p class="text-lg md:text-xl text-custom-dark-green mb-8 max-w-lg mx-auto lg:mx-0">
                    Sampaikan pengaduan Anda dengan mudah, cepat, dan transparan, sehingga setiap keluhan dapat ditangani dengan lebih tepat dan dapat dipantau perkembangannya secara langsung.
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#ajukan-pengaduan" class="bg-custom-dark-green text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:bg-opacity-90 transition duration-300">
                        Buat Pengaduan
                    </a>
                    <a href="#cek-status" class="btn-outline font-bold py-3 px-6 rounded-lg shadow-lg hover:bg-gray-200 transition duration-300">
                        Cek Status Pengaduan
                    </a>
                </div>
            </div>
            <div class="lg:w-1/2 flex justify-center lg:justify-end">
                <!-- Placeholder for the illustration -->
                <img src="https://placehold.co/600x400/F8F4E8/1A3A35?text=Illustration+Placeholder" alt="Ilustrasi Layanan Hukum" class="max-w-full h-auto">
            </div>
        </div>
    </section>

    <!-- Alur Proses Pengaduan Section -->
    <section class="bg-[#1A3A35] py-20">
        <div class="container mx-auto px-8 md:px-16 lg:px-24">
            <h2 class="text-4xl font-bold text-center text-white mb-4">Alur Proses Pengaduan</h2>
            <div class="border-t-2 border-white w-24 mx-auto mb-16"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Isi Form</h3>
                    <p class="text-sm text-gray-600">Lengkapi data diri dan keluhan hukum Anda melalui formulir yang tersedia.</p>
                </div>
                <!-- Step 2 -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Dapat Nomor</h3>
                    <p class="text-sm text-gray-600">Anda akan menerima nomor pengaduan sebagai tanda bukti laporan.</p>
                </div>
                <!-- Step 3 -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.01 12.01 0 002.944 12c0 2.894.924 5.67 2.618 8.055a11.956 11.956 0 0114.876.012A12.01 12.01 0 0021.056 12a12.01 12.01 0 00-2.012-7.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Proses Verifikasi</h3>
                    <p class="text-sm text-gray-600">Tim akan memverifikasi kebenaran data serta keluhan yang Anda sampaikan.</p>
                </div>
                <!-- Step 4 -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Cek Status</h3>
                    <p class="text-sm text-gray-600">Gunakan nomor pengaduan untuk memantau hasil tindak lanjut laporan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ajukan Pengaduan Section -->
    <section id="ajukan-pengaduan" class="bg-[#F8F4E8] py-20 h-screen flex items-center">
        <div class="container mx-auto px-8 md:px-16 lg:px-24 flex flex-col lg:flex-row items-center justify-between">
            <div class="lg:w-1/2 flex justify-center lg:justify-start mb-10 lg:mb-0">
                 <img src="https://placehold.co/600x400/F8F4E8/1A3A35?text=Illustration+Placeholder" alt="Ilustrasi Ajukan Pengaduan" class="max-w-full h-auto">
            </div>
            <div class="lg:w-1/2 text-center lg:text-left">
                <h2 class="text-4xl md:text-5xl font-extrabold text-custom-dark-green leading-tight mb-4">
                    Ajukan Pengaduan
                </h2>
                <div class="border-b-2 border-custom-dark-green w-24 mx-auto lg:mx-0 mb-8"></div>
                <p class="text-lg md:text-xl text-custom-dark-green mb-8 max-w-lg mx-auto lg:mx-0">
                    Laporkan permasalahan hukum yang Anda hadapi dengan mengisi formulir pengaduan secara online. Data yang Anda berikan akan kami jaga kerahasiaannya dan segera diproses oleh tim yang berwenang.
                </p>
                <div class="flex justify-center lg:justify-start">
                    <a href="{{ route('pengaduan.create') }}" class="bg-custom-dark-green text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:bg-opacity-90 transition duration-300">
                        Isi Formulir
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Pengaduan Online Section -->
    <section class="bg-[#1A3A35] py-20">
        <div class="container mx-auto px-8 md:px-16 lg:px-24">
            <h2 class="text-4xl font-bold text-center text-white mb-4">Keunggulan Pengaduan Online</h2>
            <div class="border-t-2 border-white w-24 mx-auto mb-16"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Keunggulan 1: Cepat -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Cepat</h3>
                    <div class="border-b-2 border-custom-dark-green w-16 mx-auto mb-4"></div>
                    <p class="text-sm text-gray-600">Setiap laporan yang Anda kirim akan langsung masuk ke sistem, sehingga dapat segera ditindaklanjuti tanpa perlu menunggu proses manual yang lama.</p>
                </div>
                <!-- Keunggulan 2: Mudah -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Mudah</h3>
                    <div class="border-b-2 border-custom-dark-green w-16 mx-auto mb-4"></div>
                    <p class="text-sm text-gray-600">Pengaduan bisa dilakukan kapan saja dan di mana saja hanya dengan mengisi formulir online, tanpa harus datang langsung ke kantor.</p>
                </div>
                <!-- Keunggulan 3: Transparan -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="w-16 h-16 bg-[#F8F4E8] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-custom-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-custom-dark-green mb-2">Transparan</h3>
                    <div class="border-b-2 border-custom-dark-green w-16 mx-auto mb-4"></div>
                    <p class="text-sm text-gray-600">Anda dapat memantau perkembangan laporan melalui fitur cek status, sehingga setiap langkah penanganan pengaduan dapat terlihat dengan jelas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cek Status Pengaduan Section -->
    <section id="cek-status" class="bg-[#F8F4E8] py-20 h-screen flex items-center">
        <div class="container mx-auto px-8 md:px-16 lg:px-24 flex flex-col lg:flex-row items-center justify-between">
            <div class="lg:w-1/2 text-center lg:text-left order-2 lg:order-1">
                <h2 class="text-4xl md:text-5xl font-extrabold text-custom-dark-green leading-tight mb-4">
                    Cek Status Pengaduan
                </h2>
                <div class="border-b-2 border-custom-dark-green w-24 mx-auto lg:mx-0 mb-8"></div>
                <p class="text-lg md:text-xl text-custom-dark-green mb-8 max-w-lg mx-auto lg:mx-0">
                    Setelah mengirim pengaduan, Anda akan menerima nomor pengaduan unik. Masukkan nomor tersebut di kolom pencarian untuk mengetahui perkembangan laporan Anda secara cepat dan transparan.
                </p>
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
                <form action="{{ route('pengaduan.cekNomor') }}" method="POST" class="flex items-center space-x-4">
                    @csrf
                    <div class="flex-grow">
                        <input type="text" name="nomor_pengaduan" id="nomor_pengaduan" placeholder="Tuliskan nomor pengaduan" class="w-full input-field rounded-lg px-4 py-2" required>
                    </div>
                    <button type="submit" class="bg-custom-dark-green text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:bg-opacity-90 transition duration-300">
                        Cek Status
                    </button>
                </form>
            </div>
            <div class="lg:w-1/2 flex justify-center lg:justify-end order-1 lg:order-2 mb-10 lg:mb-0">
                <img src="https://placehold.co/600x400/F8F4E8/1A3A35?text=Illustration+Placeholder" alt="Ilustrasi Cek Status" class="max-w-full h-auto">
            </div>
        </div>
    </section>

    <!-- The Modal -->
    <div id="statusModal" class="modal">
        <!-- Modal content -->
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div id="modalContent">
                <!-- Status details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal functionality
            const modal = document.getElementById("statusModal");
            const closeBtn = document.querySelector(".close-btn");
            const form = document.getElementById("checkStatusForm");
            const modalContent = document.getElementById("modalContent");

            // Event listener for the form submission
            form.addEventListener('submit', function(e) {
                // The form submission will now be handled by the Laravel controller.
                // The JavaScript to open the modal is removed from here.
            });

            closeBtn.onclick = function() {
                modal.style.display = "none";
            }
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }

            // Function to display the status, called by the controller
            window.showStatusModal = function(pengaduan) {
                modalContent.innerHTML = ''; // Clear previous content
                if (pengaduan) {
                    const statusBgClass = pengaduan.status === 'pending' ? 'bg-yellow-200 text-yellow-800' :
                        (pengaduan.status === 'proses' ? 'bg-blue-200 text-blue-800' : 'bg-green-200 text-green-800');
                    
                    modalContent.innerHTML = `
                        <h3 class="text-xl font-bold mb-4 text-custom-dark-green">Status Pengaduan</h3>
                        <div class="space-y-3">
                            <p><strong>Nomor Pengaduan:</strong> <span class="font-semibold text-custom-dark-green">${pengaduan.nomor_pengaduan}</span></p>
                            <p><strong>Nama:</strong> ${pengaduan.nama}</p>
                            <p><strong>Email:</strong> ${pengaduan.email}</p>
                            <p><strong>Jabatan:</strong> ${pengaduan.jabatan || '-'}</p>
                            <p><strong>No HP:</strong> ${pengaduan.no_hp || '-'}</p>
                            <p><strong>NIP:</strong> ${pengaduan.nip || '-'}</p>
                            <p><strong>Deskripsi Masalah:</strong><br>${pengaduan.deskripsi_masalah}</p>
                            <p><strong>Status:</strong> <span class="px-3 py-1 rounded-full text-sm font-medium ${statusBgClass}">
                                ${pengaduan.status.charAt(0).toUpperCase() + pengaduan.status.slice(1)}
                            </span></p>
                            ${pengaduan.file_path ? `<p class="mt-3"><strong>Lampiran:</strong> <a href="${pengaduan.file_path}" target="_blank" class="text-blue-600 hover:underline">Lihat Berkas</a></p>` : ''}
                        </div>
                    `;
                } else {
                    modalContent.innerHTML = `
                        <h3 class="text-xl font-bold mb-4 text-custom-dark-green">Status Pengaduan</h3>
                        <p class="text-red-600 font-medium">Nomor pengaduan tidak ditemukan. Mohon periksa kembali.</p>
                    `;
                }
                modal.style.display = "flex";
            };
        });
    </script>
</body>
</html>
