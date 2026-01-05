@extends('layouts.dashboard')

@section('title', 'Realisasi Pengeluaran - Simkas')
@section('page-title', 'Realisasi Pengeluaran')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-3"></i>Realisasi Pengeluaran
                </h1>
                <p class="text-purple-100">Upload nota pembelian untuk menyelesaikan realisasi</p>
            </div>
            <a href="{{ route('realization.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Expense Request Details -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>Detail Pengajuan
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengajuan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pemohon:</span>
                            <span class="font-medium">{{ $expenseRequest->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">POS:</span>
                            <span class="font-medium">{{ $expenseRequest->pos->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah:</span>
                            <span class="font-bold text-green-600">Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Disetujui:</span>
                            <span class="font-medium">{{ $expenseRequest->approved_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $expenseRequest->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Realization Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-upload mr-2 text-blue-500"></i>Upload Nota Pembelian
            </h2>
            <p class="text-gray-600 mt-2">Upload nota pembelian yang sesuai dengan pengajuan ini</p>
        </div>
        <form id="realizationForm" class="p-6" enctype="multipart/form-data" action="{{ route('realization.realize', $expenseRequest->id) }}" method="POST">
            @csrf
            <div class="space-y-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2"></i>Jumlah Real Pembelian
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Jumlah yang diajukan</label>
                            <div class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700">
                                Rp {{ number_format($expenseRequest->amount, 0, ',', '.') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Jumlah real pembelian</label>
                            <input type="text" name="real_amount" id="realAmountInput" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan jumlah real (contoh: 1,000,000)" value="{{ $expenseRequest->real_amount ? number_format($expenseRequest->real_amount, 0, ',', '.') : '' }}">
                            <input type="hidden" name="real_amount_numeric" id="realAmountNumeric">
                            <p class="text-xs text-gray-500 mt-1">Masukkan jumlah yang benar-benar dibelanjakan</p>
                        </div>
                    </div>
                </div>

                <!-- Purchase Receipt Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-file-upload mr-2"></i>Nota Pembelian
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition duration-300" id="dropZone">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="purchase_receipt_file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Upload file</span>
                                    <input id="purchase_receipt_file" name="purchase_receipt_file" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" required>
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PDF, JPG, PNG hingga 2MB</p>
                        </div>
                    </div>
                    <div id="fileInfo" class="hidden mt-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file text-blue-600 mr-2"></i>
                            <span class="text-blue-800 font-medium" id="fileName"></span>
                            <button type="button" onclick="removeFile()" class="ml-auto text-blue-600 hover:text-blue-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Realization Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Catatan Realisasi (Opsional)
                    </label>
                    <textarea name="realization_notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="4" placeholder="Tambahkan catatan tentang realisasi pengeluaran ini..."></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('realization.index') }}" class="px-6 py-3 text-gray-600 hover:text-gray-800 font-medium">Batal</a>
                    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-300 flex items-center">
                        <i class="fas fa-check mr-2"></i>Realisasi Pengeluaran
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Test JavaScript execution - Simple version
console.log('=== REALIZATION PAGE JAVASCRIPT LOADED ===');
console.log('JavaScript berjalan! Halaman siap untuk upload file.');

// Simple file upload test
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Starting initialization');
    
    // Test if elements exist
    const fileInput = document.getElementById('purchase_receipt_file');
    const form = document.getElementById('realizationForm');
    
    console.log('File input exists:', !!fileInput);
    console.log('Form exists:', !!form);
    
    if (fileInput) {
        console.log('Adding file input event listener');
        fileInput.addEventListener('change', function(e) {
            console.log('FILE SELECTED:', e.target.files[0]);
            alert('File dipilih: ' + e.target.files[0].name);
            
            // Show file info
            const file = e.target.files[0];
            const fileName = document.getElementById('fileName');
            const fileInfo = document.getElementById('fileInfo');
            const dropZone = document.getElementById('dropZone');
            
            if (fileName && fileInfo && dropZone) {
                fileName.textContent = file.name;
                fileInfo.classList.remove('hidden');
                dropZone.classList.add('hidden');
            }
        });
    }
    
    if (form) {
        console.log('Adding form submit event listener');
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission
            console.log('FORM SUBMIT TRIGGERED');
            
            // Get form data
            const realAmount = document.getElementById('realAmountNumeric').value;
            const fileInput = document.getElementById('purchase_receipt_file');
            
            // Validate required fields
            if (!realAmount || parseInt(realAmount) < 1) {
                alert('Jumlah real pembelian harus lebih dari 0');
                return;
            }
            
            if (!fileInput.files[0]) {
                alert('Harap upload nota pembelian');
                return;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengupload...';
            submitBtn.disabled = true;
            
            // Show file upload status
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            if (fileInfo && fileName) {
                fileInfo.classList.add('bg-blue-100', 'border-blue-300');
                fileName.innerHTML = '<i class="fas fa-upload mr-2"></i>' + fileName.textContent + ' <span class="text-blue-600">(Sedang diupload...)</span>';
            }
            
            // Create FormData
            const formData = new FormData(form);
            
            // Send AJAX request
            fetch('{{ route("realization.realize", $expenseRequest->id) }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                console.log('Content-Type:', contentType);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                // Try to parse as JSON, if fails, handle as text/HTML
                return response.text().then(text => {
                    console.log('Response text:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Failed to parse JSON:', e);
                        console.log('Response is not JSON, likely HTML error page');
                        throw new Error('Server mengembalikan halaman error. Periksa console untuk detail.');
                    }
                });
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Show success feedback
                    const fileInfo = document.getElementById('fileInfo');
                    const fileName = document.getElementById('fileName');
                    if (fileInfo && fileName) {
                        fileInfo.classList.remove('bg-blue-100', 'border-blue-300');
                        fileInfo.classList.add('bg-green-100', 'border-green-300');
                        fileName.innerHTML = '<i class="fas fa-check mr-2 text-green-600"></i>' + fileName.textContent.replace(/\(Sedang diupload\.\.\.\)/, '') + ' <span class="text-green-600">(Berhasil!)</span>';
                    }
                    
                    // Show success message
                    const successMessage = document.createElement('div');
                    successMessage.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center';
                    successMessage.innerHTML = '<i class="fas fa-check mr-2"></i>' + data.message;
                    document.body.appendChild(successMessage);
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = '{{ route("realization.index") }}';
                    }, 2000);
            } else {
                    throw new Error(data.message || 'Unknown error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                
                // Show error feedback
                const fileInfo = document.getElementById('fileInfo');
                const fileName = document.getElementById('fileName');
                if (fileInfo && fileName) {
                    fileInfo.classList.remove('bg-blue-100', 'border-blue-300');
                    fileInfo.classList.add('bg-red-100', 'border-red-300');
                    fileName.innerHTML = '<i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>' + fileName.textContent.replace(/\(Sedang diupload\.\.\.\)/, '') + ' <span class="text-red-600">(Gagal!)</span>';
                }
                
                // Show error message
                const errorMessage = document.createElement('div');
                errorMessage.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center';
                errorMessage.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i>Terjadi kesalahan: ' + error.message;
                document.body.appendChild(errorMessage);
                
                // Remove error message after 5 seconds
                setTimeout(() => {
                    errorMessage.remove();
                }, 5000);
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }
});

// Format number with comma delimiter
function formatNumberWithCommas(value) {
    const numericValue = value.replace(/\D/g, '');
    return numericValue.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Simple amount formatting
document.addEventListener('DOMContentLoaded', function() {
    const realAmountInput = document.getElementById('realAmountInput');
    if (realAmountInput) {
        realAmountInput.addEventListener('input', function() {
            const formattedValue = formatNumberWithCommas(this.value);
            this.value = formattedValue;
            const numericValue = this.value.replace(/,/g, '');
            const hiddenInput = document.getElementById('realAmountNumeric');
            if (hiddenInput) {
                hiddenInput.value = numericValue;
            }
        });
    }
});

function removeFile() {
    const fileInput = document.getElementById('purchase_receipt_file');
    const fileInfo = document.getElementById('fileInfo');
    const dropZone = document.getElementById('dropZone');
    
    if (fileInput) fileInput.value = '';
    if (fileInfo) fileInfo.classList.add('hidden');
    if (dropZone) dropZone.classList.remove('hidden');
}
</script>
@endsection