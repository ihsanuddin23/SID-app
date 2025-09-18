    // public/js/chatbot.js - ENHANCED VERSION DENGAN FITUR AUTO-FILL NIK YANG DIPERBAIKI
    // # Statistik jumlah frasa per intent:
    // # salam: 102 frasa
    // # terima_kasih: 66 frasa
    // # batal: 68 frasa
    // # tidak_ada: 69 frasa
    // # surat_pindah: 69 frasa
    // # surat_miskin: 61 frasa
    // # surat_pengantar: 59 frasa
    // # cek_status: 68 frasa
    // # faq_sktm: 67 frasa
    // # faq_pindah: 42 frasa
    // # faq_pengantar:  143 frasa
    // # faq_umum: 78 frasa
    // # lanjut: 35 frasa
    // # tanya_nama: 23 frasa
    // # perkenalan_nama: 37 frasa
    // # tanya_layanan: 47 frasa
    // # jawaban_singkat: 147 frasa

    // Total keseluruhan: 1,080 frasa (ditambah dari 562)
    document.addEventListener('DOMContentLoaded', function() {
        const chatbotToggle = document.getElementById('chatbot-toggle');
        const chatbotBox = document.getElementById('chatbot-box');
        const chatbotClose = document.getElementById('chatbot-close');
        const chatbotMessages = document.getElementById('chatbot-messages');
        const chatbotInputField = document.getElementById('chatbot-input-field');
        const chatbotSend = document.getElementById('chatbot-send');

        // Placeholder yang lebih jelas
        chatbotInputField.placeholder = "Mulai dengan menyebutkan nama Anda...";

        let sessionId = generateSessionId();
        let currentFormType = null;
        let formFields = [];
        let currentWargaData = null; // Menyimpan data warga yang sudah tervalidasi
        let chatInitialized = false;
        let userNameProvided = false;

        // Toggle chatbot visibility
        chatbotToggle.addEventListener('click', function() {
            chatbotBox.classList.toggle('show');
            if (chatbotBox.classList.contains('show') && chatbotMessages.childElementCount === 0) {
                sendWelcomeMessage();
            }
        });

        // Close chatbot
        chatbotClose.addEventListener('click', function() {
            chatbotBox.classList.remove('show');
        });

        // Handle user input
        chatbotInputField.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        chatbotSend.addEventListener('click', function() {
            sendMessage();
        });

        // Generate session ID
        function generateSessionId() {
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                const r = Math.random() * 16 | 0;
                const v = c === 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        }

        // Send welcome message
        function sendWelcomeMessage() {
            addBotLoader();

            fetch('/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: 'halo',
                    session_id: sessionId
                })
            })
            .then(response => response.json())
            .then(data => {
                removeBotLoader();
                // PERBAIKAN: Jangan tampilkan menu langsung, biarkan backend yang menentukan
                if (data.message) {
                    addBotMessage(data.message);
                } else {
                    // Fallback jika backend tidak merespons dengan baik
                    addBotMessage('Halo! Selamat datang di Layanan Chatbot Desa Cikedokan. Boleh saya tahu nama Anda terlebih dahulu?');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                removeBotLoader();
                addBotMessage('Halo! Selamat datang di Layanan Chatbot Desa Cikedokan. Boleh saya tahu nama Anda terlebih dahulu?');
            });
        }


        // FITUR UTAMA: Validasi NIK dan auto-fill data warga
    function validateAndFillNik(nik, callback) {
        console.log('Validating NIK:', nik);

        // Validasi format NIK di frontend dulu
        if (!nik || nik.length !== 16 || !/^\d{16}$/.test(nik)) {
            console.error('Invalid NIK format:', nik);
            if (callback) callback(false);
            return;
        }

        // Tampilkan loading indicator untuk validasi NIK
        const loadingMsg = document.createElement('div');
        loadingMsg.className = 'nik-validation-loading';
        loadingMsg.style.cssText = `
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 12px;
            display: flex;
            align-items: center;
        `;
        loadingMsg.innerHTML = `
            <div class="spinner-border spinner-border-sm me-2" role="status" style="width: 16px; height: 16px;">
                <span class="visually-hidden">Loading...</span>
            </div>
            ⏳ Memvalidasi NIK dan mengisi data otomatis...
        `;

        const formElement = document.querySelector('.chatbot-form');
        if (formElement) {
            formElement.insertBefore(loadingMsg, formElement.firstChild.nextSibling);
        }

        // Kirim request ke backend dengan error handling yang lebih baik
        fetch('/validate-nik', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                nik: nik
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);

            // Cek apakah response JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response bukan JSON. Content-Type: ' + contentType);
            }

            if (!response.ok) {
                return response.json().then(errorData => {
                    throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
                });
            }

            return response.json();
        })
        .then(data => {
            console.log('NIK validation response:', data);

            // Hapus loading message
            if (loadingMsg) {
                loadingMsg.remove();
            }

            if (data.status === 'success' && data.valid) {
                // Simpan data warga untuk digunakan nanti
                currentWargaData = data.data;

                // Auto-fill form fields
                autoFillFormData(data.data);

                // Tampilkan pesan sukses dengan animasi
                const successDiv = document.createElement('div');
                successDiv.className = 'nik-validation-success';
                successDiv.style.cssText = `
                    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                    border: 2px solid #28a745;
                    color: #155724;
                    padding: 12px;
                    border-radius: 8px;
                    margin: 10px 0;
                    font-size: 12px;
                    animation: slideIn 0.3s ease-out;
                    box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
                `;
                successDiv.innerHTML = `
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <span style="font-size: 16px; margin-right: 8px;">✅</span>
                        <strong>NIK Valid!</strong>
                    </div>
                    <div style="font-size: 11px; color: #0f5132; line-height: 1.4;">
                        Data telah terisi otomatis: ${data.data.nama}<br>
                        📍 ${data.data.alamat}
                    </div>
                `;

                if (formElement) {
                    formElement.insertBefore(successDiv, formElement.firstChild.nextSibling);
                }

                if (callback) callback(true);
            } else {
                // Tampilkan pesan error dengan animasi
                const errorDiv = document.createElement('div');
                errorDiv.className = 'nik-validation-error';
                errorDiv.style.cssText = `
                    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                    border: 2px solid #dc3545;
                    color: #721c24;
                    padding: 12px;
                    border-radius: 8px;
                    margin: 10px 0;
                    font-size: 12px;
                    animation: shake 0.5s ease-in-out;
                    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
                `;
                errorDiv.innerHTML = `
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <span style="font-size: 16px; margin-right: 8px;">❌</span>
                        <strong>NIK Tidak Valid</strong>
                    </div>
                    <div style="font-size: 11px; color: #58151c;">
                        ${data.message}
                    </div>
                `;

                if (formElement) {
                    formElement.insertBefore(errorDiv, formElement.firstChild.nextSibling);
                }

                // Clear data warga
                currentWargaData = null;
                clearAutoFilledFields();

                if (callback) callback(false);
            }
        })
        .catch(error => {
            console.error('Error validating NIK:', error);

            // Hapus loading message
            if (loadingMsg) {
                loadingMsg.remove();
            }

            // Tampilkan pesan error yang lebih detail
            const errorDiv = document.createElement('div');
            errorDiv.className = 'nik-validation-error';
            errorDiv.style.cssText = `
                background: #f8d7da;
                border: 1px solid #f5c6cb;
                color: #721c24;
                padding: 10px;
                border-radius: 5px;
                margin: 10px 0;
                font-size: 12px;
            `;

            let errorMessage = 'Terjadi kesalahan saat memvalidasi NIK.';
            if (error.message) {
                if (error.message.includes('NIK tersebut tidak terdaftar')) {
                    errorMessage = 'NIK tersebut tidak terdaftar dalam database kependudukan desa.';
                } else if (error.message.includes('fetch')) {
                    errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
                } else {
                    errorMessage = error.message;
                }
            }

            errorDiv.innerHTML = `❌ ${errorMessage}`;

            if (formElement) {
                formElement.insertBefore(errorDiv, formElement.firstChild.nextSibling);
            }

            // Clear data warga
            currentWargaData = null;
            clearAutoFilledFields();

            if (callback) callback(false);
        });
    }

        // Auto-fill form data berdasarkan data warga yang sudah divalidasi
    // Auto-fill form data berdasarkan data warga yang sudah divalidasi - DIPERBAIKI
    // PERBAIKAN: Auto-fill form data berdasarkan data warga yang sudah divalidasi - DIPERBAIKI
    // PERBAIKAN 1: Update mapping field untuk pendidikan (sekitar baris 110-140 di chatbot.js)
        function autoFillFormData(wargaData) {
        console.log('Auto-filling form with data:', wargaData);

        if (!wargaData) {
            console.error('No warga data provided for auto-fill');
            return;
        }

        // FIELD MAPPING YANG DISESUAIKAN DENGAN TEMPLATE ASLI - DIPERBAIKI
        const fieldMapping = {
            // Data utama
            'nama': wargaData.nama || '',
            'tempat_lahir': wargaData.tempat_lahir || '',
            'tanggal_lahir': wargaData.tanggal_lahir || '',
            'umur': wargaData.umur || '',

            // Alamat - disesuaikan dengan template
            'alamat': wargaData.alamat || '', // Untuk template yang menggunakan 'alamat'
            'alamat_sekarang': wargaData.alamat || '', // Untuk template yang menggunakan 'alamat_sekarang'

            // Data pribadi lainnya
            'pendidikan': wargaData.pendidikan || 'BELUM MENGISI',
            'warga_negara': wargaData.kewarganegaraan || 'WNI',
            'kewarganegaraan': wargaData.kewarganegaraan || 'WNI',
            'agama': wargaData.agama || 'Islam',
            'jenis_kelamin': wargaData.jenis_kelamin || '',
            'pekerjaan': wargaData.pekerjaan || 'Belum/Tidak Bekerja',
            'telepon': wargaData.telepon || '',
            'nomor_kk': wargaData.nomor_kk || '',
            'golongan_darah': wargaData.gol_darah || 'Tidak Tahu',
            'gol_darah': wargaData.gol_darah || 'Tidak Tahu',

            // PERBAIKAN UTAMA: Field-field ini tidak boleh di auto-fill, biarkan kosong
            // Ini untuk menghindari error count() pada template blade
        };

        // Auto-fill fields yang ada di form
        let filledCount = 0;
        Object.keys(fieldMapping).forEach(fieldName => {
            const inputElement = document.getElementById(`chatbot-form-${fieldName}`);
            if (inputElement && fieldMapping[fieldName]) {
                console.log(`Filling field ${fieldName} with value:`, fieldMapping[fieldName]);

                if (inputElement.tagName === 'SELECT') {
                    // Handle dropdown selection
                    const valueToMatch = fieldMapping[fieldName].trim();
                    let optionToSelect = null;

                    // Exact match dengan value
                    optionToSelect = Array.from(inputElement.options).find(option =>
                        option.value === valueToMatch
                    );

                    // Exact match dengan text
                    if (!optionToSelect) {
                        optionToSelect = Array.from(inputElement.options).find(option =>
                            option.text === valueToMatch
                        );
                    }

                    // Mapping khusus untuk pendidikan
                    if (!optionToSelect && fieldName === 'pendidikan') {
                        const pendidikanMappings = {
                            'TIDAK / BELUM SEKOLAH': 'TIDAK / BELUM SEKOLAH',
                            'BELUM TAMAT SD/SEDERAJAT': 'BELUM TAMAT SD/SEDERAJAT',
                            'TAMAT SD / SEDERAJAT': 'TAMAT SD / SEDERAJAT',
                            'SLTP/SEDERAJAT': 'SLTP/SEDERAJAT',
                            'SLTA / SEDERAJAT': 'SLTA / SEDERAJAT',
                            'DIPLOMA I / II': 'DIPLOMA I / II',
                            'AKADEMI/ DIPLOMA III/S. MUDA': 'AKADEMI/ DIPLOMA III/S. MUDA',
                            'DIPLOMA IV/ STRATA I': 'DIPLOMA IV/ STRATA I',
                            'STRATA II': 'STRATA II',
                            'STRATA III': 'STRATA III',
                            'BELUM MENGISI': 'BELUM MENGISI',
                            'SD': 'TAMAT SD / SEDERAJAT',
                            'SMP': 'SLTP/SEDERAJAT',
                            'SMA': 'SLTA / SEDERAJAT',
                            'Diploma': 'AKADEMI/ DIPLOMA III/S. MUDA',
                            'Sarjana': 'DIPLOMA IV/ STRATA I',
                            'Pascasarjana': 'STRATA II'
                        };

                        const mappedValue = pendidikanMappings[valueToMatch];
                        if (mappedValue) {
                            optionToSelect = Array.from(inputElement.options).find(option =>
                                option.value === mappedValue
                            );
                        }
                    }

                    if (optionToSelect) {
                        inputElement.value = optionToSelect.value;
                        const event = new Event('change', { bubbles: true });
                        inputElement.dispatchEvent(event);
                    } else {
                        console.warn(`Option not found for ${fieldName} with value: ${fieldMapping[fieldName]}`);
                        if (inputElement.options.length > 1) {
                            inputElement.value = inputElement.options[1].value;
                        }
                    }
                } else {
                    // Untuk input text, textarea, date
                    inputElement.value = fieldMapping[fieldName];
                }

                filledCount++;

                // Visual feedback
                inputElement.style.backgroundColor = '#e8f5e8';
                inputElement.style.border = '2px solid #28a745';
                inputElement.style.boxShadow = '0 0 5px rgba(40, 167, 69, 0.3)';

                // PERBAIKAN: Disable field yang sudah auto-fill kecuali telepon, pengikut, dan fields manual lainnya
                const manualFields = ['telepon', 'keterangan', 'pengikut', 'rt_rw_dusun_tujuan',
                                    'alamat_tujuan', 'desa_kelurahan_tujuan', 'kec_kab_prov_tujuan',
                                    'alasan_pindah', 'klasifikasi_pindah', 'jenis_kepindahan',
                                    'status_kk_tidak_pindah', 'status_kk_pindah', 'tanggal_pindah', 'keperluan',
                                    'berlaku_dari', 'berlaku_sampai'];

                if (!manualFields.includes(fieldName)) {
                    inputElement.readOnly = true;
                    inputElement.style.cursor = 'not-allowed';
                    if (inputElement.tagName === 'SELECT') {
                        inputElement.disabled = true;
                    }
                    inputElement.title = 'Data terisi otomatis dari database kependudukan';
                } else {
                    inputElement.title = 'Data dari database, dapat diedit jika perlu';
                }
            }
        });

        console.log(`Auto-filled ${filledCount} fields from warga data`);
    }

        function getFormFieldsForLetterType(letterType) {
            console.log('🔍 Getting form fields for letter type:', letterType); // Debug log

            const baseFields = [
                { name: 'nik', label: 'NIK', type: 'text', required: true, auto_fill: false }
            ];

            const pendidikanOptions = [
                'TIDAK / BELUM SEKOLAH',
                'BELUM TAMAT SD/SEDERAJAT',
                'TAMAT SD / SEDERAJAT',
                'SLTP/SEDERAJAT',
                'SLTA / SEDERAJAT',
                'DIPLOMA I / II',
                'AKADEMI/ DIPLOMA III/S. MUDA',
                'DIPLOMA IV/ STRATA I',
                'STRATA II',
                'STRATA III',
                'BELUM MENGISI'
            ];

            // PERBAIKAN: Pastikan semua case menggunakan nama yang konsisten
            switch (letterType) {
                case 'surat_pengantar':
                    console.log('✅ Creating fields for Surat Pengantar');
                    return [
                        ...baseFields,
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true, options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true, options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true, options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },
                        // FIELD WAJIB UNTUK SURAT PENGANTAR
                        { name: 'keperluan', label: 'Keperluan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'keterangan', label: 'Keterangan', type: 'textarea', required: false, auto_fill: false },
                        { name: 'berlaku_dari', label: 'Berlaku Dari', type: 'date', required: true, auto_fill: false },
                        { name: 'berlaku_sampai', label: 'Berlaku Sampai', type: 'date', required: true, auto_fill: false }
                    ];

                case 'surat_miskin': // SKTM
                    console.log('✅ Creating fields for SKTM');
                    return [
                        ...baseFields,
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true, options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true, options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true, options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },
                        // FIELD WAJIB UNTUK SKTM
                        { name: 'keperluan', label: 'Keperluan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'berlaku_dari', label: 'Berlaku Dari', type: 'date', required: true, auto_fill: false },
                        { name: 'berlaku_sampai', label: 'Berlaku Sampai', type: 'date', required: true, auto_fill: false }
                    ];

                case 'surat_pindah':
                    console.log('✅ Creating fields for Surat Pindah');
                    return [
                        ...baseFields,
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true, options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true, options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true, options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },
                        { name: 'telepon', label: 'Telepon Pemohon', type: 'text', required: false, auto_fill: true },
                        // Field khusus surat pindah - TIDAK ADA berlaku_dari/berlaku_sampai
                        { name: 'alasan_pindah', label: 'Alasan Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['PEKERJAAN', 'PENDIDIKAN', 'KEAMANAN', 'KESEHATAN', 'PERUMAHAN', 'KELUARGA', 'LAINNYA'] },
                        { name: 'klasifikasi_pindah', label: 'Klasifikasi Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['DALAM SATU DESA/KELURAHAN', 'ANTAR DESA/KELURAHAN', 'ANTAR KECAMATAN', 'ANTAR KAB/KOTA', 'ANTAR PROVINSI'] },
                        { name: 'alamat_tujuan', label: 'Alamat Tujuan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'rt_rw_dusun_tujuan', label: 'RT/RW/Dusun Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'desa_kelurahan_tujuan', label: 'Desa/Kelurahan Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'kec_kab_prov_tujuan', label: 'Kec/Kab/Prov Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'jenis_kepindahan', label: 'Jenis Kepindahan', type: 'select', required: true, auto_fill: false,
                        options: ['KEP. KELUARGA', 'KEP. KELUARGA DAN SELURUH ANGG. KELUARGA', 'KEP. KELUARGA DAN SBG. ANGG. KELUARGA', 'ANGG. KELUARGA'] },
                        { name: 'status_kk_tidak_pindah', label: 'Status KK Bagi Yang Tidak Pindah', type: 'select', required: false, auto_fill: false,
                        options: ['NUMPANG KK', 'MEMBUAT KK BARU', 'NOMOR KK TETAP'] },
                        { name: 'pengikut', label: 'Pengikut (Nama dan NIK)', type: 'textarea', required: false, auto_fill: false,
                        placeholder: 'Format: Nama Lengkap (NIK: 1234567890123456)\nSetiap nama di baris baru\nKosongkan jika tidak ada pengikut' },
                        { name: 'status_kk_pindah', label: 'Status KK Bagi Yang Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['NUMPANG KK', 'MEMBUAT KK BARU', 'NOMOR KK TETAP'] },
                        { name: 'tanggal_pindah', label: 'Tanggal Pindah', type: 'date', required: true, auto_fill: false },
                        { name: 'keterangan', label: 'Keterangan', type: 'textarea', required: false, auto_fill: false }
                    ];

                default:
                    console.warn('⚠️ Unknown letter type:', letterType);
                    return baseFields;
            }
        }

    // PERBAIKAN: Enhanced validateAndFillNik function dengan error handling yang lebih baik
    function validateAndFillNik(nik, callback) {
        console.log('Validating NIK:', nik);

        // Validasi format NIK di frontend dulu
        if (!nik || nik.length !== 16 || !/^\d{16}$/.test(nik)) {
            console.error('Invalid NIK format:', nik);
            showValidationMessage('error', '❌ Format NIK tidak valid. NIK harus terdiri dari 16 digit angka.');
            if (callback) callback(false);
            return;
        }

        // Tampilkan loading indicator untuk validasi NIK
        showValidationMessage('loading', '⏳ Memvalidasi NIK dan mengisi data otomatis...');

        // Kirim request ke backend dengan error handling yang lebih baik
        fetch('/validate-nik', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                nik: nik
            })
        })
        .then(response => {
            console.log('Response status:', response.status);

            // Hapus loading message
            clearValidationMessages();

            // Cek apakah response JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response bukan JSON. Content-Type: ' + contentType);
            }

            if (!response.ok) {
                return response.json().then(errorData => {
                    throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
                });
            }

            return response.json();
        })
        .then(data => {
            console.log('NIK validation response:', data);

            if (data.status === 'success' && data.valid) {
                // Simpan data warga untuk digunakan nanti
                currentWargaData = data.data;

                // Auto-fill form fields
                autoFillFormData(data.data);

                // Tampilkan pesan sukses
                showValidationMessage('success',
                    `✅ <strong>NIK Valid!</strong><br>` +
                    `Data telah terisi otomatis: <strong>${data.data.nama}</strong><br>` +
                    `📍 ${data.data.alamat}`
                );

                if (callback) callback(true);
            } else {
                // Clear data warga
                currentWargaData = null;
                clearAutoFilledFields();

                showValidationMessage('error',
                    `❌ <strong>NIK Tidak Valid</strong><br>` +
                    `${data.message}`
                );

                if (callback) callback(false);
            }
        })
        .catch(error => {
            console.error('Error validating NIK:', error);

            // Clear data warga
            currentWargaData = null;
            clearAutoFilledFields();

            let errorMessage = 'Terjadi kesalahan saat memvalidasi NIK.';
            if (error.message) {
                if (error.message.includes('tidak terdaftar')) {
                    errorMessage = 'NIK tersebut tidak terdaftar dalam database kependudukan desa.';
                } else if (error.message.includes('fetch')) {
                    errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
                } else {
                    errorMessage = error.message;
                }
            }

            showValidationMessage('error', `❌ ${errorMessage}`);

            if (callback) callback(false);
        });
    }

    // TAMBAHAN: Helper function untuk menampilkan pesan validasi
    function showValidationMessage(type, message) {
        clearValidationMessages();

        const formElement = document.querySelector('.chatbot-form');
        if (!formElement) return;

        const messageDiv = document.createElement('div');
        messageDiv.className = `nik-validation-${type}`;

        const styles = {
            loading: `
                background: #fff3cd;
                border: 1px solid #ffeaa7;
                color: #856404;
            `,
            success: `
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                border: 2px solid #28a745;
                color: #155724;
                box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
            `,
            error: `
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                border: 2px solid #dc3545;
                color: #721c24;
                box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
            `
        };

        messageDiv.style.cssText = `
            ${styles[type]}
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            font-size: 12px;
            animation: ${type === 'success' ? 'slideIn' : 'shake'} 0.3s ease-out;
        `;

        if (type === 'loading') {
            // HANYA SPINNER - TANPA TEKS PANJANG
            messageDiv.innerHTML = `
                <div style="display: flex; align-items: center;">
                    <div style="
                        width: 16px;
                        height: 16px;
                        border: 2px solid #ffeaa7;
                        border-top: 2px solid #856404;
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                        margin-right: 8px;
                    "></div>
                    <span>Memvalidasi...</span>
                </div>
            `;
        } else {
            messageDiv.innerHTML = message;
        }

        formElement.insertBefore(messageDiv, formElement.firstChild.nextSibling);
    }

    // Helper function untuk clear validation messages
    function clearValidationMessages() {
        const existingMessages = document.querySelectorAll('.nik-validation-success, .nik-validation-error, .nik-validation-loading');
        existingMessages.forEach(msg => msg.remove());
    }

        // Clear auto-filled fields
        function clearAutoFilledFields() {
            formFields.forEach(field => {
                if (field.auto_fill && field.name !== 'nik') {
                    const inputElement = document.getElementById(`chatbot-form-${field.name}`);
                    if (inputElement) {
                        inputElement.value = '';
                        inputElement.style.backgroundColor = '';
                        inputElement.style.border = '';
                        inputElement.style.boxShadow = '';
                        inputElement.readOnly = false;
                        inputElement.style.cursor = '';
                        inputElement.title = '';
                    }
                }
            });
        }

        // Validasi input formulir
        function validateInput(field, value) {
            if (field.required && (!value || value.toString().trim() === '')) {
                return {
                    isValid: false,
                    errorMessage: `${field.label} harus diisi`
                };
            }

            if (!field.required && (!value || value.toString().trim() === '')) {
                return { isValid: true };
            }

            switch (field.type) {
                case 'text':
                    if (field.name === 'nik') {
                        if (!/^\d{16}$/.test(value)) {
                            return {
                                isValid: false,
                                errorMessage: 'NIK harus berisi 16 digit angka'
                            };
                        }
                    }
                    break;

                case 'date':
                    input = document.createElement('input');
                    input.type = 'date';
                    input.id = `chatbot-form-${field.name}`;
                    input.className = 'form-control';
                    input.style.cssText = `
                        width: 100%;
                        padding: 10px;
                        border: 2px solid #e9ecef;
                        border-radius: 6px;
                        font-size: 13px;
                        transition: all 0.3s ease;
                    `;

                    // PERBAIKAN LOGIC DATE FIELDS
                    if (field.name === 'berlaku_dari') {
                        // Set default ke hari ini
                        input.value = new Date().toISOString().split('T')[0];
                        input.min = new Date().toISOString().split('T')[0]; // Tidak boleh kurang dari hari ini

                        // Event listener untuk update berlaku_sampai otomatis
                        input.addEventListener('change', function() {
                            const berlakuSampaiInput = document.getElementById('chatbot-form-berlaku_sampai');
                            if (berlakuSampaiInput && this.value) {
                                const startDate = new Date(this.value);
                                const endDate = new Date(startDate);
                                endDate.setMonth(endDate.getMonth() + 6); // Default 6 bulan
                                berlakuSampaiInput.value = endDate.toISOString().split('T')[0];
                                berlakuSampaiInput.min = this.value; // berlaku_sampai tidak boleh kurang dari berlaku_dari
                            }
                        });
                    } else if (field.name === 'berlaku_sampai') {
                        // Set default ke 6 bulan dari sekarang
                        const futureDate = new Date();
                        futureDate.setMonth(futureDate.getMonth() + 6);
                        input.value = futureDate.toISOString().split('T')[0];
                        input.min = new Date().toISOString().split('T')[0]; // Tidak boleh kurang dari hari ini
                    } else if (field.name === 'tanggal_pindah') {
                        input.min = new Date().toISOString().split('T')[0];
                        input.value = new Date().toISOString().split('T')[0];
                    } else if (field.name === 'tanggal_lahir') {
                        // Set max date untuk tanggal lahir (tidak boleh di masa depan)
                        input.max = new Date().toISOString().split('T')[0];
                    }
                    break;
                case 'select':
                    if (field.options && field.options.length > 0 && !field.options.includes(value)) {
                        return {
                            isValid: false,
                            errorMessage: `${field.label} harus dipilih dari opsi yang tersedia`
                        };
                    }
                    break;
            }

            return { isValid: true };
        }

        // Validasi nomor antrian
        function isValidQueueNumber(text) {
            return /^DESA-\d+$/i.test(text);
        }

        // Deteksi nomor antrian dari pesan
        function detectQueueNumber(message) {
            const patterns = [
                /cek status.*?nomor\s+(DESA-\d+)/i,
                /status\s+(DESA-\d+)/i,
                /surat\s+(DESA-\d+)/i,
                /(nomor\s+)?antrian\s+(DESA-\d+)/i,
                /\b(DESA-\d+)\b/i
            ];

            for (const pattern of patterns) {
                const match = message.match(pattern);
                if (match) {
                    if (pattern.toString().includes('antrian')) {
                        return match[2];
                    }
                    return match[1];
                }
            }

            return null;
        }

        // Deteksi respon "tidak ada"
        function isTidakAdaResponse(message) {
            const tidakAdaPatterns = [
                /^tidak ada$/i, /^tidak$/i, /^tidak perlu$/i, /^cukup$/i,
                /^sudah cukup$/i, /^sudah$/i, /^tidak terima kasih$/i, /^ga ada$/i,
                /^gak ada$/i, /^tidak ada lagi$/i, /^udah$/i, /^nggak ada$/i,
                /^ngga ada$/i, /^tidak usah$/i, /^gak usah$/i, /^udah itu aja$/i,
                /^cukup sekian$/i, /^itu saja$/i, /^itu aja$/i
            ];

            return tidakAdaPatterns.some(pattern => pattern.test(message));
        }


    // PERBAIKAN: Pastikan field name konsisten dengan yang diharapkan server
        function getFormFieldsForLetterType(letterType) {
            const baseFields = [
                { name: 'nik', label: 'NIK', type: 'text', required: true, auto_fill: false }
            ];

            // PERBAIKAN: Options pendidikan yang sesuai dengan database
            const pendidikanOptions = [
                'TIDAK / BELUM SEKOLAH',
                'BELUM TAMAT SD/SEDERAJAT',
                'TAMAT SD / SEDERAJAT',
                'SLTP/SEDERAJAT',
                'SLTA / SEDERAJAT',
                'DIPLOMA I / II',
                'AKADEMI/ DIPLOMA III/S. MUDA',
                'DIPLOMA IV/ STRATA I',
                'STRATA II',
                'STRATA III',
                'BELUM MENGISI'
            ];

            switch (letterType) {
                case 'surat_pengantar':
                    return [
                        ...baseFields,
                        // Data auto-fill dari database warga
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true,
                        options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true,
                        options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true,
                        options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },

                        // Data yang perlu diisi manual - PERBAIKAN: Pastikan name konsisten
                        { name: 'keperluan', label: 'Keperluan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'keterangan', label: 'Keterangan', type: 'textarea', required: false, auto_fill: false },
                        { name: 'berlaku_dari', label: 'Berlaku Dari', type: 'date', required: true, auto_fill: false },
                        { name: 'berlaku_sampai', label: 'Berlaku Sampai', type: 'date', required: true, auto_fill: false }
                    ];

                case 'surat_miskin': // SKTM
                    return [
                        ...baseFields,
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true,
                        options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true,
                        options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true,
                        options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },

                        // PERBAIKAN: Pastikan field name konsisten untuk SKTM
                        { name: 'keperluan', label: 'Keperluan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'berlaku_dari', label: 'Berlaku Dari', type: 'date', required: true, auto_fill: false },
                        { name: 'berlaku_sampai', label: 'Berlaku Sampai', type: 'date', required: true, auto_fill: false }
                    ];

                case 'surat_pindah':
                    return [
                        ...baseFields,
                        { name: 'nama', label: 'Nama Lengkap', type: 'text', required: true, auto_fill: true },
                        { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'text', required: true, auto_fill: true },
                        { name: 'tanggal_lahir', label: 'Tanggal Lahir', type: 'date', required: true, auto_fill: true },
                        { name: 'alamat', label: 'Alamat', type: 'textarea', required: true, auto_fill: true },
                        { name: 'pendidikan', label: 'Pendidikan', type: 'select', required: true, auto_fill: true,
                        options: pendidikanOptions },
                        { name: 'warga_negara', label: 'Kewarganegaraan', type: 'select', required: true, auto_fill: true,
                        options: ['WNI', 'WNA'] },
                        { name: 'agama', label: 'Agama', type: 'select', required: true, auto_fill: true,
                        options: ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] },
                        { name: 'telepon', label: 'Telepon Pemohon', type: 'text', required: false, auto_fill: true },

                        // Field khusus surat pindah - tidak ada berlaku_dari/berlaku_sampai
                        { name: 'alasan_pindah', label: 'Alasan Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['PEKERJAAN', 'PENDIDIKAN', 'KEAMANAN', 'KESEHATAN', 'PERUMAHAN', 'KELUARGA', 'LAINNYA'] },
                        { name: 'klasifikasi_pindah', label: 'Klasifikasi Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['DALAM SATU DESA/KELURAHAN', 'ANTAR DESA/KELURAHAN', 'ANTAR KECAMATAN', 'ANTAR KAB/KOTA', 'ANTAR PROVINSI'] },
                        { name: 'alamat_tujuan', label: 'Alamat Tujuan', type: 'textarea', required: true, auto_fill: false },
                        { name: 'rt_rw_dusun_tujuan', label: 'RT/RW/Dusun Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'desa_kelurahan_tujuan', label: 'Desa/Kelurahan Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'kec_kab_prov_tujuan', label: 'Kec/Kab/Prov Tujuan', type: 'text', required: true, auto_fill: false },
                        { name: 'jenis_kepindahan', label: 'Jenis Kepindahan', type: 'select', required: true, auto_fill: false,
                        options: ['KEP. KELUARGA', 'KEP. KELUARGA DAN SELURUH ANGG. KELUARGA', 'KEP. KELUARGA DAN SBG. ANGG. KELUARGA', 'ANGG. KELUARGA'] },
                        { name: 'status_kk_tidak_pindah', label: 'Status KK Bagi Yang Tidak Pindah', type: 'select', required: false, auto_fill: false,
                        options: ['NUMPANG KK', 'MEMBUAT KK BARU', 'NOMOR KK TETAP'] },
                        {
                            name: 'pengikut',
                            label: 'Pengikut (Nama dan NIK)',
                            type: 'textarea',
                            required: false,
                            auto_fill: false,
                            placeholder: 'Format: Nama Lengkap (NIK: 1234567890123456)\nSetiap nama di baris baru\nKosongkan jika tidak ada pengikut'
                        },
                        { name: 'status_kk_pindah', label: 'Status KK Bagi Yang Pindah', type: 'select', required: true, auto_fill: false,
                        options: ['NUMPANG KK', 'MEMBUAT KK BARU', 'NOMOR KK TETAP'] },
                        { name: 'tanggal_pindah', label: 'Tanggal Pindah', type: 'date', required: true, auto_fill: false },
                        { name: 'keterangan', label: 'Keterangan', type: 'textarea', required: false, auto_fill: false }
                    ];

                default:
                    return baseFields;
            }
        }

        // Deteksi intent pembuatan surat
        function detectLetterIntent(message) {
            const lowerMessage = message.toLowerCase();

            // PERBAIKAN: Cek apakah ini pertanyaan FAQ terlebih dahulu
            if (isFaqQuestion(message)) {
                return null; // Biarkan server NLP yang menangani FAQ
            }

            // PERBAIKAN: Hanya deteksi intent yang sangat eksplisit saja
            // Kurangi agresivitas deteksi untuk menghindari konflik dengan alur nama
            const veryExplicitIntents = {
                'surat_pengantar': [
                    'buat surat pengantar sekarang', 'langsung buat pengantar',
                    'tolong buatkan pengantar sekarang', 'form pengantar'
                ],
                'surat_pindah': [
                    'buat surat pindah sekarang', 'langsung buat pindah',
                    'tolong buatkan surat pindah sekarang', 'form pindah'
                ],
                'surat_miskin': [
                    'buat sktm sekarang', 'langsung buat sktm',
                    'tolong buatkan sktm sekarang', 'form sktm'
                ]
            };

            // Hanya cek intent yang sangat eksplisit
            for (const [intent, phrases] of Object.entries(veryExplicitIntents)) {
                if (phrases.some(phrase => lowerMessage.includes(phrase))) {
                    return intent;
                }
            }

            return null; // Biarkan server NLP yang menangani sebagian besar kasus
        }

        function checkStatusAndRetryDownload(queueNumber, maxRetries) {
        let retryCount = 0;

        const retryInterval = setInterval(() => {
            retryCount++;
            console.log(`🔄 Retry attempt ${retryCount}/${maxRetries} for queue: ${queueNumber}`);

            fetch('/chatbot/check-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    queue_number: queueNumber
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.download_url) {
                    console.log('✅ Retry successful, found download URL');
                    clearInterval(retryInterval);

                    setTimeout(() => {
                        addDownloadButton(data.download_url, queueNumber);
                        addBotMessage("📄 Surat telah siap! Silakan klik tombol download di atas.");
                    }, 500);

                    return;
                }

                if (retryCount >= maxRetries) {
                    console.log('❌ Max retries reached, giving up');
                    clearInterval(retryInterval);
                    addBotMessage(`Nomor antrian Anda: ${queueNumber}\n\nJika surat belum tersedia, silakan coba cek status lagi dalam beberapa menit dengan mengetik nomor antrian tersebut.`);
                }
            })
            .catch(error => {
                console.error('Error in retry attempt:', error);
                if (retryCount >= maxRetries) {
                    clearInterval(retryInterval);
                    addBotMessage("Terjadi masalah saat memproses surat. Silakan hubungi petugas desa dengan nomor antrian: " + queueNumber);
                }
            });

        }, 2000); // retry setiap 2 detik
        }

        function debugResponseData(data, context = 'Unknown') {
            console.group(`🐛 DEBUG RESPONSE DATA - ${context}`);

            console.log('📋 Response Status:', data.status);
            console.log('💬 Response Message:', data.message);

            const downloadRelatedKeys = Object.keys(data).filter(key =>
                key.includes('pdf') ||
                key.includes('download') ||
                key.includes('file') ||
                key.includes('path') ||
                key.includes('url') ||
                key.includes('queue') ||
                key.includes('antrian')
            );

            console.log('🔍 Download-related keys found:', downloadRelatedKeys);

            downloadRelatedKeys.forEach(key => {
                console.log(`   ${key}:`, data[key]);
            });

            console.log('📦 All response keys:', Object.keys(data));
            console.log('🔢 Response object length:', Object.keys(data).length);

            console.groupEnd();
        }

        // MAIN FUNCTION: Mengirim pesan
        function sendMessage() {
            const message = chatbotInputField.value.trim();

            if (message === '' && !currentFormType) return;

            // Handle form cancellation
            if (currentFormType && message.toLowerCase() === 'batal') {
                addUserMessage(message);
                chatbotInputField.value = '';

                const formElement = document.querySelector('.chatbot-form');
                if (formElement) {
                    formElement.remove();
                }

                currentFormType = null;
                formFields = [];
                currentWargaData = null;

                addBotLoader();
                // Send cancellation to backend
                fetch('/chatbot/message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        message: 'batal',
                        session_id: sessionId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    removeBotLoader();
                    addBotMessage('Pengisian formulir telah dibatalkan. Ada yang bisa saya bantu lainnya?');
                })
                .catch(error => {
                    console.error('Error:', error);
                    removeBotLoader();
                    addBotMessage('Pengisian formulir telah dibatalkan. Ada yang bisa saya bantu lainnya?');
                });
                return;
            }

            addUserMessage(message);
            chatbotInputField.value = '';
            addBotLoader();

            // Handle form submission
            if (currentFormType) {
                console.group('📝 FORM SUBMISSION DEBUG');
                console.log('Current Form Type:', currentFormType);
                console.log('Available Fields:', formFields.map(f => f.name));

                const formData = {};
                let isValid = true;
                let errorMessages = [];

                // Collect and validate form data
                formFields.forEach(field => {
                    const inputElement = document.getElementById(`chatbot-form-${field.name}`);
                    console.log(`Checking field ${field.name}:`, {
                        elementExists: !!inputElement,
                        elementValue: inputElement ? inputElement.value : 'ELEMENT NOT FOUND',
                        required: field.required
                    });

                    if (inputElement) {
                        let value = inputElement.value;
                        if (typeof value === 'string') {
                            value = value.trim();
                        }
                        formData[field.name] = value;

                        const validationResult = validateInput(field, value);
                        if (!validationResult.isValid) {
                            isValid = false;
                            errorMessages.push(validationResult.errorMessage);
                            inputElement.style.borderColor = '#dc3545';
                            inputElement.style.backgroundColor = '#fff5f5';
                        } else {
                            inputElement.style.borderColor = '#28a745';
                            inputElement.style.backgroundColor = '#f8fff8';
                        }
                    } else if (field.required) {
                        isValid = false;
                        errorMessages.push(`Field ${field.label} tidak ditemukan di form`);
                    }
                });

                console.log('Form Data Collected:', formData);
                console.log('Validation Status:', { isValid, errorMessages });
                console.groupEnd();

                // Enhanced validation for date fields
                if ((currentFormType === 'surat_pengantar' || currentFormType === 'surat_miskin')) {
                    if (!formData.berlaku_dari || formData.berlaku_dari === '') {
                        isValid = false;
                        errorMessages.push('Berlaku Dari harus diisi');
                    }
                    if (!formData.berlaku_sampai || formData.berlaku_sampai === '') {
                        isValid = false;
                        errorMessages.push('Berlaku Sampai harus diisi');
                    }

                    // Validate date range
                    if (formData.berlaku_dari && formData.berlaku_sampai) {
                        const dateFrom = new Date(formData.berlaku_dari);
                        const dateTo = new Date(formData.berlaku_sampai);
                        if (dateTo <= dateFrom) {
                            isValid = false;
                            errorMessages.push('Tanggal berlaku sampai harus setelah tanggal berlaku dari');
                        }
                    }
                }

                // NIK validation
                if (formData.nik && !currentWargaData) {
                    isValid = false;
                    errorMessages.push('NIK belum tervalidasi. Pastikan NIK yang Anda masukkan terdaftar.');
                }

                if (!isValid) {
                    removeBotLoader();
                    addBotMessage(`Formulir belum valid:\n${errorMessages.join('\n')}`);

                    const submitBtn = document.querySelector('.chatbot-form-submit');
                    if (submitBtn) {
                        submitBtn.textContent = 'Kirim Pengajuan';
                        submitBtn.disabled = false;
                    }
                    return;
                }

                // Map form data
                const mappedFormData = { ...formData };
                if (formData.warga_negara) {
                    mappedFormData.kewarganegaraan = formData.warga_negara;
                }

                // Submit form
                fetch('/chatbot/submit-form', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        form_type: currentFormType,
                        form_data: mappedFormData
                    })
                })
                .then(response => response.json())
                .then(data => {
                    removeBotLoader();

                    if (data && data.status === 'success') {
                        // Remove form
                        const formElement = document.querySelector('.chatbot-form');
                        if (formElement) {
                            formElement.remove();
                        }

                        // Reset form state
                        currentFormType = null;
                        formFields = [];
                        currentWargaData = null;

                        // Show success message
                        if (data.message) {
                            addBotMessage(data.message);
                        }

                        // Handle download
                        const pdfPath = data.pdf_path || data.file_path;
                        const queueNumber = data.queue_number || data.nomor_antrian;
                        let downloadUrl = data.download_url;

                        if (!downloadUrl && pdfPath) {
                            downloadUrl = window.location.origin + '/storage/' + pdfPath;
                        }

                        if (pdfPath && queueNumber && downloadUrl) {
                            setTimeout(() => {
                                addDownloadButton(downloadUrl, queueNumber);
                                addBotMessage("Surat berhasil dibuat! Silakan klik tombol download di atas.");
                            }, 1000);
                        } else if (queueNumber) {
                            setTimeout(() => {
                                addBotMessage("Surat berhasil dibuat dengan nomor antrian: " + queueNumber);
                                addBotMessage("File sedang diproses. Silakan tunggu beberapa saat.");
                            }, 1000);
                        }
                    } else {
                        const errorMessage = data.message || data.error || 'Terjadi kesalahan tidak dikenal.';
                        addBotMessage(`Gagal mengirim formulir: ${errorMessage}`);
                    }
                })
                .catch(error => {
                    console.error('Error submitting form:', error);
                    removeBotLoader();
                    addBotMessage('Terjadi kesalahan saat mengirim formulir. Silakan coba lagi.');
                });

                return;
            }

            // Handle other message types...
            const letterIntent = detectLetterIntent(message);
            if (letterIntent && !currentFormType) {
                removeBotLoader();

                const letterTypes = {
                    'surat_pengantar': 'Surat Pengantar',
                    'surat_pindah': 'Surat Keterangan Pindah',
                    'surat_miskin': 'Surat Keterangan Tidak Mampu (SKTM)'
                };

                addBotMessage(`Baik, saya akan membantu Anda membuat ${letterTypes[letterIntent]}. Silakan lengkapi data berikut:`);

                currentFormType = letterIntent;
                formFields = getFormFieldsForLetterType(letterIntent);

                showForm(letterIntent, formFields);
                return;
            }

            // Send to NLP backend
            fetch('/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: message,
                    session_id: sessionId
                })
            })
            .then(response => response.json())
            .then(data => {
                removeBotLoader();
                handleBotResponse(data);
            })
            .catch(error => {
                console.error('Error:', error);
                removeBotLoader();
                addBotMessage('Maaf, terjadi kesalahan. Silakan coba lagi nanti.');
            });
        }

        // ENHANCED: Tampilkan form dengan fitur auto-fill NIK yang diperbaiki
        function showForm(formType, fields) {
            console.group('🏗️ CREATING FORM - ENHANCED DEBUG');
            console.log('Form Type:', formType);
            console.log('Total Fields:', fields.length);
            console.log('Field Details:');
            fields.forEach((field, index) => {
                console.log(`  ${index + 1}. ${field.name} (${field.type}) - Required: ${field.required}, Auto-fill: ${field.auto_fill}`);
            });
            // Cek apakah berlaku_dari dan berlaku_sampai ada
            const hasBerlakuDari = fields.some(f => f.name === 'berlaku_dari');
            const hasBerlakuSampai = fields.some(f => f.name === 'berlaku_sampai');
            console.log('Has berlaku_dari:', hasBerlakuDari);
            console.log('Has berlaku_sampai:', hasBerlakuSampai);
            console.groupEnd();

            if ((formType === 'surat_pengantar' || formType === 'surat_miskin') && (!hasBerlakuDari || !hasBerlakuSampai)) {
                console.warn('⚠️ Missing berlaku fields, adding them...');

                if (!hasBerlakuDari) {
                    fields.push({ name: 'berlaku_dari', label: 'Berlaku Dari', type: 'date', required: true, auto_fill: false });
                }
                if (!hasBerlakuSampai) {
                    fields.push({ name: 'berlaku_sampai', label: 'Berlaku Sampai', type: 'date', required: true, auto_fill: false });
                }
            }

            const formDiv = document.createElement('div');
            formDiv.className = 'chatbot-form';
            formDiv.style.cssText = `
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 10px;
                padding: 20px;
                margin: 15px 0;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            `;

            // Header form
            const formHeader = document.createElement('div');
            formHeader.style.cssText = `
                text-align: center;
                margin-bottom: 20px;
                padding-bottom: 15px;
                border-bottom: 2px solid #007bff;
            `;
            formHeader.innerHTML = `
                <h5 style="color: #007bff; margin-bottom: 10px;">📝 Form Pengajuan Surat</h5>
                <small style="color: #6c757d;">Isi data dengan lengkap dan benar</small>
            `;
            formDiv.appendChild(formHeader);

            // Petunjuk pembatalan
            const cancelHint = document.createElement('div');
            cancelHint.className = 'chatbot-form-cancel-hint';
            cancelHint.style.cssText = `
                background: #fff3cd;
                border: 1px solid #ffeaa7;
                color: #856404;
                padding: 8px 12px;
                border-radius: 5px;
                margin-bottom: 15px;
                font-size: 11px;
                text-align: center;
            `;
            cancelHint.innerHTML = '💡 Ketik "batal" untuk membatalkan pengisian formulir';
            formDiv.appendChild(cancelHint);

            // Generate form fields
            fields.forEach((field, index) => {
                // PERBAIKAN: Debug logging untuk setiap field
                console.log(`Creating field ${index + 1}:`, field);

                const fieldDiv = document.createElement('div');
                fieldDiv.className = 'chatbot-form-field';
                fieldDiv.style.cssText = `
                    margin-bottom: 20px;
                    animation: slideInUp 0.3s ease-out ${index * 0.1}s both;
                `;

                const label = document.createElement('label');
                label.setAttribute('for', `chatbot-form-${field.name}`);
                label.style.cssText = `
                    display: block;
                    margin-bottom: 8px;
                    font-weight: 600;
                    color: #495057;
                    font-size: 13px;
                `;
                label.textContent = field.label + (field.required ? ' *' : '');

                // Indikator auto-fill
                if (field.auto_fill) {
                    const autoFillIndicator = document.createElement('span');
                    autoFillIndicator.className = 'auto-fill-indicator';
                    autoFillIndicator.style.cssText = `
                        background: #28a745;
                        color: white;
                        font-size: 9px;
                        padding: 2px 6px;
                        border-radius: 10px;
                        margin-left: 8px;
                        font-weight: normal;
                    `;
                    autoFillIndicator.textContent = 'AUTO';
                    label.appendChild(autoFillIndicator);
                }

                let input;

                switch (field.type) {
                    case 'select':
                        input = document.createElement('select');
                        input.id = `chatbot-form-${field.name}`;
                        input.className = 'form-control';
                        input.style.cssText = `
                            width: 100%;
                            padding: 10px;
                            border: 2px solid #e9ecef;
                            border-radius: 6px;
                            font-size: 13px;
                            transition: all 0.3s ease;
                        `;

                        const emptyOption = document.createElement('option');
                        emptyOption.value = '';
                        emptyOption.textContent = `-- Pilih ${field.label} --`;
                        input.appendChild(emptyOption);

                        if (field.options && field.options.length > 0) {
                            field.options.forEach(optionText => {
                                const option = document.createElement('option');
                                option.value = optionText;
                                option.textContent = optionText;
                                input.appendChild(option);
                            });
                        }
                        break;

                    case 'textarea':
                        input = document.createElement('textarea');
                        input.id = `chatbot-form-${field.name}`;
                        input.className = 'form-control';
                        input.rows = 3;
                        input.style.cssText = `
                            width: 100%;
                            padding: 10px;
                            border: 2px solid #e9ecef;
                            border-radius: 6px;
                            font-size: 13px;
                            resize: vertical;
                            transition: all 0.3s ease;
                        `;

                        // PERBAIKAN: Tambahkan placeholder jika ada
                        if (field.placeholder) {
                            input.placeholder = field.placeholder;
                        }
                        break;

                    case 'date':
                        input = document.createElement('input');
                        input.type = 'date';
                        input.id = `chatbot-form-${field.name}`;
                        input.className = 'form-control';
                        input.style.cssText = `
                            width: 100%;
                            padding: 10px;
                            border: 2px solid #e9ecef;
                            border-radius: 6px;
                            font-size: 13px;
                            transition: all 0.3s ease;
                        `;

                        // PERBAIKAN: Set default values untuk date fields
                        if (field.name === 'berlaku_dari') {
                            input.value = new Date().toISOString().split('T')[0];

                            input.addEventListener('change', function() {
                                const berlakuSampaiInput = document.getElementById('chatbot-form-berlaku_sampai');
                                if (berlakuSampaiInput && this.value) {
                                    const startDate = new Date(this.value);
                                    const endDate = new Date(startDate);
                                    endDate.setMonth(endDate.getMonth() + 6);
                                    berlakuSampaiInput.value = endDate.toISOString().split('T')[0];
                                    berlakuSampaiInput.min = this.value;
                                }
                            });
                        } else if (field.name === 'berlaku_sampai') {
                            const futureDate = new Date();
                            futureDate.setMonth(futureDate.getMonth() + 6);
                            input.value = futureDate.toISOString().split('T')[0];
                            input.min = new Date().toISOString().split('T')[0];
                        } else if (field.name === 'tanggal_pindah') {
                            input.min = new Date().toISOString().split('T')[0];
                            input.value = new Date().toISOString().split('T')[0];
                        } else if (field.name === 'tanggal_lahir') {
                            // Set max date untuk tanggal lahir (tidak boleh di masa depan)
                            input.max = new Date().toISOString().split('T')[0];
                        }

                        // PERBAIKAN: Debug logging untuk date input
                        console.log(`Created date input for ${field.name}:`, {
                            id: input.id,
                            value: input.value,
                            min: input.min,
                            max: input.max
                        });
                        break;

                    default:
                        input = document.createElement('input');
                        input.type = field.type || 'text';
                        input.id = `chatbot-form-${field.name}`;
                        input.className = 'form-control';
                        input.style.cssText = `
                            width: 100%;
                            padding: 10px;
                            border: 2px solid #e9ecef;
                            border-radius: 6px;
                            font-size: 13px;
                            transition: all 0.3s ease;
                        `;

                        if (field.name === 'nik') {
                            input.pattern = "\\d{16}";
                            input.maxLength = 16;
                            input.minLength = 16;
                            input.title = "NIK harus berisi 16 digit angka";
                            input.placeholder = "Masukkan 16 digit angka NIK";
                        }
                }

                if (field.required) {
                    input.required = true;
                }

                // Focus effects
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#007bff';
                    this.style.boxShadow = '0 0 0 3px rgba(0, 123, 255, 0.1)';
                });

                input.addEventListener('blur', function() {
                    this.style.borderColor = '#e9ecef';
                    this.style.boxShadow = 'none';
                });

                // NIK validation handler
                if (field.name === 'nik') {
                    let validationTimeout;

                    input.addEventListener('blur', function() {
                        const nik = this.value.trim();
                        if (nik && /^\d{16}$/.test(nik)) {
                            clearValidationMessages();
                            validateAndFillNik(nik);
                        } else if (nik && nik.length > 0) {
                            currentWargaData = null;
                            clearAutoFilledFields();
                        }
                    });

                    input.addEventListener('input', function() {
                        const nik = this.value.trim();
                        clearTimeout(validationTimeout);

                        this.style.backgroundColor = '';
                        this.style.borderColor = '#e9ecef';

                        if (currentWargaData && currentWargaData.nik !== nik) {
                            currentWargaData = null;
                            clearAutoFilledFields();
                        }

                        if (nik.length === 16 && /^\d{16}$/.test(nik)) {
                            this.style.borderColor = '#28a745';
                            this.style.backgroundColor = '#f8fff8';

                            validationTimeout = setTimeout(() => {
                                clearValidationMessages();
                                validateAndFillNik(nik);
                            }, 1000);
                        } else if (nik.length > 0) {
                            if (!/^\d*$/.test(nik)) {
                                this.style.borderColor = '#dc3545';
                                this.style.backgroundColor = '#fff5f5';
                            } else if (nik.length < 16) {
                                this.style.borderColor = '#ffc107';
                                this.style.backgroundColor = '#fffdf5';
                            }
                        }
                    });

                    input.addEventListener('keypress', function(e) {
                        if (!/[\d]/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'Enter', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                            e.preventDefault();
                        }
                    });
                }

                fieldDiv.appendChild(label);
                fieldDiv.appendChild(input);

                // Help text untuk field tertentu
                if (field.name === 'nik') {
                    const helpText = document.createElement('small');
                    helpText.className = 'form-text';
                    helpText.style.cssText = `
                        color: #6c757d;
                        font-size: 11px;
                        margin-top: 5px;
                        display: block;
                    `;
                    helpText.innerHTML = '🔍 NIK harus 16 digit angka. Data akan terisi otomatis setelah NIK tervalidasi.';
                    fieldDiv.appendChild(helpText);
                }

                // PERBAIKAN: Debug logging untuk field yang dibuat
                console.log(`Field ${field.name} created with ID: chatbot-form-${field.name}`);

                formDiv.appendChild(fieldDiv);
            });

            // Submit button
            const submitBtn = document.createElement('button');
            submitBtn.className = 'btn btn-primary chatbot-form-submit';
            submitBtn.textContent = '📤 Kirim Pengajuan';
            submitBtn.style.cssText = `
                width: 100%;
                padding: 15px;
                background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 20px;
            `;

            submitBtn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 5px 15px rgba(0, 123, 255, 0.4)';
            });

            submitBtn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });

            submitBtn.addEventListener('click', function(e) {
                e.preventDefault();
                this.textContent = '⏳ Mengirim...';
                this.disabled = true;

                // PERBAIKAN: Debug form sebelum submit
                console.group('📤 FORM SUBMIT DEBUG');
                fields.forEach(field => {
                    const element = document.getElementById(`chatbot-form-${field.name}`);
                    console.log(`Field ${field.name}:`, {
                        exists: !!element,
                        value: element ? element.value : 'ELEMENT NOT FOUND',
                        required: field.required
                    });
                });
                console.groupEnd();

                setTimeout(() => {
                    sendMessage();
                }, 500);
            });

            formDiv.appendChild(submitBtn);
            chatbotMessages.appendChild(formDiv);
            scrollToBottom();

            // Focus pada input NIK
            const nikField = document.getElementById(`chatbot-form-nik`);
            if (nikField) {
                setTimeout(() => {
                    nikField.focus();
                }, 300);
            }

            // PERBAIKAN: Verify all fields were created
            setTimeout(() => {
                console.group('✅ FORM CREATION VERIFICATION');
                fields.forEach(field => {
                    const element = document.getElementById(`chatbot-form-${field.name}`);
                    if (!element) {
                        console.error(`❌ Field ${field.name} NOT FOUND in DOM`);
                    } else {
                        console.log(`✅ Field ${field.name} found in DOM with value:`, element.value);
                    }
                });
                console.groupEnd();
            }, 1000);
        }

        // Helper function untuk clear validation messages
        function clearValidationMessages() {
            const existingMessages = document.querySelectorAll('.nik-validation-success, .nik-validation-error, .nik-validation-loading');
            existingMessages.forEach(msg => msg.remove());
        }

        // Handle bot response
        function handleBotResponse(data) {
            if (!data || data.status !== 'success') {
                addBotMessage('Maaf, terjadi kesalahan pada sistem.');
                return;
            }

            // Handle form cancellation
            if (data.form_cancelled) {
                const formElement = document.querySelector('.chatbot-form');
                if (formElement) {
                    formElement.remove();
                }
                currentFormType = null;
                formFields = [];
                currentWargaData = null;
            }

            // Handle chat reset
            if (data.reset_chat) {
                addBotMessage(data.message);
                return;
            }

            // Process message dengan formatting admin notes
            let message = data.message;
            if (message && message.includes('Catatan admin:')) {
                message = message.replace('Catatan admin:', '<strong>Catatan admin:</strong>');
                data.message = message;
            }

            addBotMessage(data.message);
            chatbotInputField.disabled = false;
            chatbotSend.disabled = false;

            // PERBAIKAN KRITIS: Handle show_form response dari backend
            if (data.show_form && data.form_type) {
                console.log('Backend requested form display:', data.form_type);

                currentFormType = data.form_type;

                // Gunakan form_fields dari backend jika ada, otherwise gunakan default
                if (data.form_fields && data.form_fields.length > 0) {
                    formFields = data.form_fields;
                } else {
                    formFields = getFormFieldsForLetterType(data.form_type);
                }

                showForm(data.form_type, formFields);
                return;
            }

            // Handle placeholder updates
            if (data.intent === 'request_name' || data.intent === 'clarify_name') {
                setTimeout(() => {
                    chatbotInputField.focus();
                    chatbotInputField.placeholder = "Ketik nama lengkap Anda...";
                }, 500);
            } else if (data.intent === 'name_received' || data.intent === 'welcome_with_name') {
                chatbotInputField.placeholder = "Pilih layanan atau tanyakan sesuatu...";
            }
        }

        function handleChoiceResponse(message) {
        // Cek apakah pesan adalah pilihan 1 atau 2
        if (message.trim() === '1' || message.trim() === '2') {
            return true;
        }

        // Cek apakah pesan adalah "lanjut" setelah melihat syarat
        const lanjutPatterns = ['lanjut', 'lanjutkan', 'ya lanjut', 'siap lanjut', 'oke lanjut', 'sudah siap', 'siap'];
        if (lanjutPatterns.includes(message.toLowerCase())) {
            return true;
        }

        return false;
        }


        // ENHANCED: Download button dengan animasi dan feedback
    function addDownloadButton(downloadUrl, queueNumber) {
            console.log('Creating simple download button:', { downloadUrl, queueNumber });

            // Hapus button yang sudah ada jika ada
            const existingButton = document.querySelector('.chatbot-download-button');
            if (existingButton) {
                existingButton.remove();
            }

            const buttonDiv = document.createElement('div');
            buttonDiv.className = 'chatbot-download-button';
            buttonDiv.style.cssText = `
                text-align: center;
                margin: 15px 0;
                padding: 20px;
                background: #f8fff8;
                border: 2px solid #28a745;
                border-radius: 10px;
                box-shadow: 0 4px 10px rgba(40, 167, 69, 0.2);
            `;

            // Container untuk button utama
            const buttonContainer = document.createElement('div');
            buttonContainer.style.cssText = `
                margin-bottom: 15px;
            `;

            // Button download utama
            const downloadBtn = document.createElement('a');
            downloadBtn.href = downloadUrl;
            downloadBtn.download = `surat_${queueNumber}.pdf`;
            downloadBtn.target = '_blank';
            downloadBtn.rel = 'noopener noreferrer';
            downloadBtn.style.cssText = `
                display: inline-block;
                padding: 15px 30px;
                background: #28a745;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
                font-size: 16px;
                transition: background-color 0.3s ease;
                border: none;
                cursor: pointer;
                box-shadow: 0 3px 8px rgba(40, 167, 69, 0.3);
            `;
            downloadBtn.innerHTML = '📄 Download Surat PDF';

            // Hover effect
            downloadBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#218838';
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 5px 12px rgba(40, 167, 69, 0.4)';
            });

            downloadBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '#28a745';
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 3px 8px rgba(40, 167, 69, 0.3)';
            });

            // Click feedback
            downloadBtn.addEventListener('click', function(e) {
                console.log('Download button clicked:', downloadUrl);

                // Feedback visual
                this.innerHTML = '⏳ Mengunduh...';
                this.style.backgroundColor = '#6c757d';
                this.style.pointerEvents = 'none';

                // Reset button setelah 3 detik
                setTimeout(() => {
                    this.innerHTML = '📄 Download Surat PDF';
                    this.style.backgroundColor = '#28a745';
                    this.style.pointerEvents = 'auto';
                }, 3000);

                // Tambahkan pesan konfirmasi setelah delay singkat
                setTimeout(() => {
                    addBotMessage('📥 File sedang diunduh! Periksa folder Download Anda.');
                }, 500);
            });

            // Info card dengan nomor antrian
            const infoCard = document.createElement('div');
            infoCard.style.cssText = `
                background: rgba(40, 167, 69, 0.1);
                border: 1px solid rgba(40, 167, 69, 0.3);
                border-radius: 8px;
                padding: 15px;
                margin-top: 15px;
                text-align: center;
            `;

            infoCard.innerHTML = `
                <div style="margin-bottom: 10px;">
                    <strong style="color: #155724; font-size: 14px;">Nomor Antrian</strong><br>
                    <span style="color: #28a745; font-size: 18px; font-weight: bold; font-family: monospace;">${queueNumber}</span>
                </div>
                <div style="font-size: 12px; color: #0f5132; line-height: 1.5;">
                    💡 Simpan nomor antrian ini untuk pengecekan status<br>
                    📱 Ketik nomor antrian di chat untuk cek status surat
                </div>
            `;

            // Tombol alternatif jika download tidak jalan
            const alternativeBtn = document.createElement('button');
            alternativeBtn.style.cssText = `
                display: inline-block;
                padding: 10px 20px;
                background: #17a2b8;
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 12px;
                cursor: pointer;
                margin-top: 10px;
                transition: background-color 0.3s ease;
            `;
            alternativeBtn.innerHTML = '🔗 Buka Link Download';
            alternativeBtn.addEventListener('click', function() {
                window.open(downloadUrl, '_blank');
            });

            alternativeBtn.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#138496';
            });

            alternativeBtn.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '#17a2b8';
            });

            // Susun semua elemen
            buttonContainer.appendChild(downloadBtn);
            buttonDiv.appendChild(buttonContainer);
            buttonDiv.appendChild(infoCard);
            buttonDiv.appendChild(alternativeBtn);

            chatbotMessages.appendChild(buttonDiv);
            scrollToBottom();

            console.log('Download button successfully created and added to DOM');
    }

    function handleDownloadError(queueNumber) {
    const errorDiv = document.createElement('div');
    errorDiv.style.cssText = `
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
        padding: 15px;
        border-radius: 8px;
        margin: 15px 0;
        text-align: center;
    `;

    errorDiv.innerHTML = `
        <div style="margin-bottom: 10px;">
            <strong>⚠️ File belum tersedia</strong>
        </div>
        <div style="font-size: 12px; line-height: 1.5;">
            Nomor antrian: <strong>${queueNumber}</strong><br>
            Silakan tunggu beberapa menit atau hubungi petugas desa
        </div>
    `;

    chatbotMessages.appendChild(errorDiv);
    scrollToBottom();
    }

    /**
     * Tambahkan efek celebrasi
     */
    function addCelebrationEffect() {
        const celebration = document.createElement('div');
        celebration.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9999;
        `;
        celebration.innerHTML = '🎉';
        celebration.style.animation = 'celebrate 2s ease-out forwards';

        document.body.appendChild(celebration);

        setTimeout(() => {
            if (celebration.parentNode) {
                celebration.parentNode.removeChild(celebration);
            }
        }, 2000);
    }

        // Message functions
        function addUserMessage(message) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'chatbot-message user-message';
            messageDiv.style.cssText = `
                background: #007bff;
                color: white;
                padding: 12px 16px;
                border-radius: 18px 18px 4px 18px;
                margin: 10px 0;
                max-width: 80%;
                margin-left: auto;
                word-wrap: break-word;
                animation: slideInRight 0.3s ease-out;
            `;
            messageDiv.textContent = message;
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom();
        }

        function addBotMessage(message) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'chatbot-message bot-message';
            messageDiv.style.cssText = `
                background: #f8f9fa;
                color: #495057;
                padding: 12px 16px;
                border-radius: 18px 18px 18px 4px;
                margin: 10px 0;
                max-width: 80%;
                border: 1px solid #dee2e6;
                word-wrap: break-word;
                animation: slideInLeft 0.3s ease-out;
            `;

            if (message.includes("DESA-202508150001")) {
                message = message.replace("DESA-202508150001", "DESA-202508150001");
            }

            messageDiv.innerHTML = message.replace(/\n/g, '<br>');
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom();
        }

        function addBotLoader() {
            const loaderDiv = document.createElement('div');
            loaderDiv.className = 'chatbot-message bot-message bot-loader';
            loaderDiv.id = 'bot-loader';
            loaderDiv.style.cssText = `
                background: #f8f9fa;
                padding: 16px;
                border-radius: 18px 18px 18px 4px;
                margin: 10px 0;
                max-width: 80%;
                border: 1px solid #dee2e6;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 40px;
                animation: slideInLeft 0.3s ease-out;
            `;

            // LOADING HANYA DENGAN SPINNER - TANPA TEKS APAPUN
            loaderDiv.innerHTML = `
                <div style="
                    width: 20px;
                    height: 20px;
                    border: 3px solid #e9ecef;
                    border-top: 3px solid #007bff;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                "></div>
            `;

            chatbotMessages.appendChild(loaderDiv);
            scrollToBottom();
            chatbotInputField.disabled = true;
            chatbotSend.disabled = true;
        }

        // Fungsi untuk menghapus loader bot
        function removeBotLoader() {
            const loader = document.getElementById('bot-loader');
            if (loader) {
                loader.remove();
            }

            // Aktifkan kembali input field dan tombol kirim
            chatbotInputField.disabled = false;
            chatbotSend.disabled = false;
        }

        // Fungsi untuk scroll ke bawah chatbox
        function scrollToBottom() {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }
        function isFaqQuestion(message) {
        const lowerMessage = message.toLowerCase();

        const faqPatterns = [
            // Pattern untuk SKTM FAQ
            /kriteria.*sktm/i,
            /syarat.*tidak mampu/i,
            /syarat.*sktm/i,
            /siapa.*layak.*sktm/i,
            /kriteria.*tidak mampu/i,
            /dokumen.*sktm/i,
            /berkas.*tidak mampu/i,
            /keperluan.*sktm/i,
            /fungsi.*sktm/i,
            /kegunaan.*tidak mampu/i,
            /manfaat.*sktm/i,

            // Pattern untuk Surat Pindah FAQ
            /syarat.*pindah/i,
            /dokumen.*pindah/i,
            /alasan.*pindah/i,
            /berkas.*pindah/i,
            /persyaratan.*pindah/i,

            // Pattern untuk Surat Pengantar FAQ
            /syarat.*pengantar/i,
            /dokumen.*pengantar/i,
            /pengantar.*untuk.*apa/i,
            /kegunaan.*pengantar/i,
            /fungsi.*pengantar/i,
            /berkas.*pengantar/i,

            // Pattern umum FAQ
            /jam.*buka/i,
            /jam.*tutup/i,
            /jam.*pelayanan/i,
            /jam.*operasional/i,
            /biaya.*surat/i,
            /gratis.*tidak/i,
            /berapa.*biaya/i,
            /tarif.*surat/i,
            /ongkos.*surat/i,
            /lama.*proses/i,
            /waktu.*proses/i,
            /berapa.*hari/i,
            /kapan.*selesai/i,
            /alamat.*kantor/i,
            /dimana.*kantor/i,
            /lokasi.*desa/i,
            /telepon.*desa/i,
            /kontak.*desa/i,

            // Pattern kata tanya umum
            /^apa.*syarat/i,
            /^bagaimana.*cara/i,
            /^berapa.*lama/i,
            /^dimana.*lokasi/i,
            /^kapan.*jam/i,
            /^siapa.*yang.*bisa/i
        ];

        return faqPatterns.some(pattern => pattern.test(message));
        }

        // PERBAIKAN: Fungsi detectLetterIntent yang lebih akurat
        function detectLetterIntent(message) {
            const lowerMessage = message.toLowerCase();

            // Cek apakah ini pertanyaan FAQ terlebih dahulu
            if (isFaqQuestion(message)) {
                return null;
            }

            // Intent eksplisit berdasarkan konteks pembuatan surat
            const explicitIntents = {
                'surat_pengantar': [
                    'buat surat pengantar', 'mau buat pengantar', 'bikin surat pengantar',
                    'ajukan surat pengantar', 'perlu surat pengantar', 'butuh surat pengantar',
                    'surat pengantar'
                ],
                'surat_pindah': [
                    'buat surat pindah', 'mau pindah rumah', 'pindah alamat', 'bikin surat pindah',
                    'ajukan surat pindah', 'surat pindah'
                ],
                'surat_miskin': [
                    'buat surat tidak mampu', 'buat sktm', 'mau buat surat miskin',
                    'bikin surat tidak mampu', 'ajukan sktm', 'butuh sktm',
                    'surat tidak mampu', 'sktm'
                ]
            };

            for (const [intent, phrases] of Object.entries(explicitIntents)) {
                if (phrases.some(phrase => lowerMessage.includes(phrase))) {
                    console.log(`Detected intent: ${intent} from message: ${message}`);
                    return intent;
                }
            }

            return null;
        }
    });
