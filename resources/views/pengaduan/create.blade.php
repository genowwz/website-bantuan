<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulir Pengaduan</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F4E8;
        }
        .text-custom-dark-green {
            color: #1A3A35;
        }
        .bg-custom-dark-green {
            background-color: #1A3A35;
        }
        .input-field {
            border: 1px solid #D1D5DB;
            background-color: #F9FAFB;
        }
        .input-field:focus {
            outline: none;
            border-color: #1A3A35;
            box-shadow: 0 0 0 2px rgba(26, 58, 53, 0.2);
        }
        @keyframes gradient-animation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-gradient {
            background: linear-gradient(-45deg, #F8F4E8, #EFEBE0, #DBDACD, #CECABE);
            background-size: 400% 400%;
            animation: gradient-animation 15s ease infinite;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-12 relative">
    <div class="absolute inset-0 z-0 animated-gradient"></div>
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-4xl flex flex-col md:flex-row overflow-hidden z-10 relative">
        <!-- Sidebar/Step Section -->
        <div class="w-full md:w-1/3 bg-gray-50 p-8 rounded-l-2xl flex flex-col space-y-6">
            <h2 class="text-2xl font-bold text-custom-dark-green mb-6">
                Formulir Pengaduan
            </h2>
            <ul class="space-y-4">
                <li id="step-data-diri" class="flex items-center space-x-3 text-custom-dark-green font-semibold opacity-50 transition-opacity duration-300">
                    <span class="step-icon w-6 h-6 flex items-center justify-center rounded-full border-2 border-current">
                        1
                    </span>
                    <span>Data Diri</span>
                </li>
                <li id="step-detail-masalah" class="flex items-center space-x-3 text-custom-dark-green font-semibold opacity-50 transition-opacity duration-300">
                    <span class="step-icon w-6 h-6 flex items-center justify-center rounded-full border-2 border-current">
                        2
                    </span>
                    <span>Detail Masalah</span>
                </li>
                <li id="step-lampirkan-berkas" class="flex items-center space-x-3 text-custom-dark-green font-semibold opacity-50 transition-opacity duration-300">
                    <span class="step-icon w-6 h-6 flex items-center justify-center rounded-full border-2 border-current">
                        3
                    </span>
                    <span>Lampirkan Berkas</span>
                </li>
            </ul>
        </div>
        <!-- Form Section -->
        <div class="w-full md:w-2/3 p-8">
            {{-- Notifikasi sukses --}}
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error handling --}}
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-lg">
                    <ul class="list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="pengaduanForm" action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <!-- Personal Details Section -->
                <div class="space-y-4" data-step="1">
                    <h4 class="text-xl font-semibold text-gray-700">Data Diri</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-600 text-sm font-medium">Nama Lengkap</label>
                            <input type="text" name="nama" class="mt-1 w-full input-field rounded-lg px-4 py-2" required>
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm font-medium">Email</label>
                            <input type="email" name="email" class="mt-1 w-full input-field rounded-lg px-4 py-2" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-600 text-sm font-medium">Jabatan</label>
                            <input type="text" name="jabatan" class="mt-1 w-full input-field rounded-lg px-4 py-2">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm font-medium">No HP</label>
                            <input type="text" name="no_hp" class="mt-1 w-full input-field rounded-lg px-4 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm font-medium">NIP</label>
                        <input type="text" name="nip" class="mt-1 w-full input-field rounded-lg px-4 py-2">
                    </div>
                </div>

                <!-- Problem Description Section -->
                <div class="space-y-4 pt-4 border-t border-gray-200" data-step="2">
                    <h4 class="text-xl font-semibold text-gray-700">Detail Masalah</h4>
                    <div>
                        <label class="block text-gray-600 text-sm font-medium">Deskripsi Masalah</label>
                        <textarea name="deskripsi_masalah" rows="6" class="mt-1 w-full input-field rounded-lg px-4 py-2" required></textarea>
                    </div>
                    <div>
                        <label class="block text-gray-600 text-sm font-medium">Nomor Pengaduan Kepolisian (opsional)</label>
                        <input type="text" name="nomor_pengaduan_kepolisian" class="mt-1 w-full input-field rounded-lg px-4 py-2">
                    </div>
                </div>

                <!-- File Upload Section -->
                <div class="space-y-4 pt-4 border-t border-gray-200" data-step="3">
                    <h4 class="text-xl font-semibold text-gray-700">Lampirkan Berkas</h4>
                    <div>
                        <label class="block text-gray-600 text-sm font-medium">Upload Berkas (PDF, DOC, JPG, PNG)</label>
                        <input type="file" name="file" id="file_upload" class="mt-1 w-full file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 rounded-lg px-4 py-2 cursor-pointer">
                    </div>
                </div>

                <div class="flex justify-end pt-6">
                    <button type="submit" class="bg-custom-dark-green text-white py-3 px-8 rounded-lg shadow-lg hover:bg-opacity-90 transition duration-300 font-bold">
                        Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('pengaduanForm');
            const step1 = document.getElementById('step-data-diri');
            const step2 = document.getElementById('step-detail-masalah');
            const step3 = document.getElementById('step-lampirkan-berkas');
            const steps = [step1, step2, step3];

            function validateStep(stepId) {
                const stepSection = document.querySelector(`[data-step="${stepId}"]`);
                if (!stepSection) return false;

                const inputs = stepSection.querySelectorAll('input, textarea');
                let allInputsFilled = true;

                if (stepId === 1) {
                    inputs.forEach(input => {
                        // All fields in step 1 must be filled
                        if (!input.value.trim()) {
                            allInputsFilled = false;
                        }
                    });
                    return allInputsFilled;
                } else if (stepId === 2) {
                    inputs.forEach(input => {
                        // Only required fields in step 2 must be filled
                        if (input.hasAttribute('required') && !input.value.trim()) {
                            allInputsFilled = false;
                        }
                    });
                    return allInputsFilled;
                } else if (stepId === 3) {
                    // Check if a file has been selected
                    const fileInput = document.getElementById('file_upload');
                    return fileInput && fileInput.files.length > 0;
                }
                
                return false;
            }

            function updateStepIcons() {
                steps.forEach((step, index) => {
                    const isCompleted = validateStep(index + 1);
                    const icon = step.querySelector('.step-icon');
                    if (isCompleted) {
                        step.classList.add('opacity-100');
                        icon.innerHTML = `<svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>`;
                        icon.classList.remove('border-current');
                    } else {
                        step.classList.remove('opacity-100');
                        icon.innerHTML = index + 1;
                        icon.classList.add('border-current');
                    }
                });
            }

            form.addEventListener('input', updateStepIcons);

            // Initial check on page load
            updateStepIcons();
        });
    </script>
</body>
</html>
