<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sistem Absensi Digital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      padding: 20px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
    }
    #reader {
      width: 100%;
      max-width: 600px;
      border: 2px solid #007bff;
      border-radius: 10px;
      overflow: hidden;
      margin: 0 auto;
      min-height: 400px;
    }
    .scan-info {
      background-color: #e9ecef;
      border-radius: 5px;
      padding: 10px;
      margin-bottom: 15px;
      text-align: center;
    }
    .camera-select {
      margin-bottom: 15px;
    }
    .scanner-active {
      border: 3px solid #28a745 !important;
    }
    .scan-result-container {
      max-height: 500px;
      overflow-y: auto;
      border: 1px solid #dee2e6;
      border-radius: 5px;
      padding: 15px;
      background-color: #f8f9fa;
    }
    .scan-result-item {
      padding: 15px;
      margin-bottom: 10px;
      border-radius: 8px;
      border-left: 4px solid #007bff;
    }
    .scan-result-item.success {
      border-left-color: #28a745;
      background-color: #d4edda;
    }
    .scan-result-item.error {
      border-left-color: #dc3545;
      background-color: #f8d7da;
    }
    .scan-result-item.warning {
      border-left-color: #ffc107;
      background-color: #fff3cd;
    }
    .scan-result-item.info {
      border-left-color: #17a2b8;
      background-color: #d1ecf1;
    }
    .scanner-column {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .single-result {
      text-align: center;
      padding: 20px;
    }
    .result-icon {
      font-size: 3rem;
      margin-bottom: 15px;
    }
    .result-title {
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .result-details {
      margin-top: 15px;
      padding: 10px;
      background-color: rgba(255, 255, 255, 0.7);
      border-radius: 5px;
    }
    .scanner-controls {
      margin-top: 20px;
      padding: 15px;
      background-color: #f8f9fa;
      border-radius: 8px;
      border: 1px solid #dee2e6;
    }
    .scanner-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .scanner-type-selector {
      margin-bottom: 15px;
      padding: 10px;
      background-color: #e9f7fe;
      border-radius: 8px;
      border: 1px solid #b8e6ff;
    }
    .external-scanner-section {
      margin-top: 15px;
      padding: 15px;
      background-color: #f8f9fa;
      border-radius: 8px;
      border: 1px dashed #6c757d;
    }
    .external-scanner-input {
      font-size: 1.2rem;
      text-align: center;
      letter-spacing: 2px;
    }
    /* New styles for motivation and clock */
    .motivation-column {
      background-color: #fff;
      border-radius: 8px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .digital-clock {
      font-family: 'Courier New', monospace;
      font-size: 2.2rem;
      font-weight: bold;
      text-align: center;
      background: linear-gradient(135deg, #2c3e50, #4a6491);
      color: #ecf0f1;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .date-display {
      font-size: 1.1rem;
      text-align: center;
      margin-top: 5px;
      color: #bdc3c7;
    }
    .motivation-title {
      font-size: 1.2rem;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 2px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .motivation-text {
      font-size: 1.3rem;
      font-weight: bold;
      color: #2c3e50;
      line-height: 1.6;
      font-style: italic;
      text-align: center;
      padding: 20px;
      border-left: 4px solid #3498db;
      background-color: #f8f9fa;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .motivation-author {
      text-align: right;
      font-style: normal;
      color: #7f8c8d;
      margin-top: 15px;
      font-size: 1rem;
    }
    .scan-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
    }
    .scan-buttons .btn {
      min-width: 120px;
    }
    .card-header {
      background-color: #3b5998 !important;
    }
    .card-header-secondary {
      background-color: #6c757d !important;
    }
    /* Alignment improvements */
    .row {
      align-items: stretch;
    }
    .motivation-column, .scanner-column, .result-column {
      display: flex;
      flex-direction: column;
    }
    .scanner-column .scanner-wrapper {
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .scanner-column .scanner-controls {
      margin-top: auto;
    }
    .status-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }
    .recent-scans {
      margin-top: 20px;
      max-height: 200px;
      overflow-y: auto;
    }
    .recent-scan-item {
      padding: 8px 12px;
      margin-bottom: 5px;
      background-color: #f8f9fa;
      border-radius: 4px;
      border-left: 3px solid #007bff;
      font-size: 0.9rem;
    }
    .recent-scan-item.success {
      border-left-color: #28a745;
      background-color: #e8f5e8;
    }
    .recent-scan-item.error {
      border-left-color: #dc3545;
      background-color: #f8d7da;
    }
    .scanned-code-display {
      margin-top: 10px;
      padding: 10px;
      background-color: #e8f5e8;
      border-radius: 5px;
      border: 1px solid #c3e6cb;
      font-family: monospace;
      font-size: 1.1rem;
      text-align: center;
    }
    .scanner-status {
      padding: 10px;
      border-radius: 5px;
      margin-top: 10px;
      text-align: center;
      font-weight: bold;
    }
    .status-active {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    .status-inactive {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    .status-external {
      background-color: #d1ecf1;
      color: #0c5460;
      border: 1px solid #bee5eb;
    }
    .camera-error {
      color: #dc3545;
      text-align: center;
      padding: 20px;
    }
    .camera-error i {
      font-size: 3rem;
      margin-bottom: 15px;
    }
    .manual-input-section {
      margin-top: 20px;
      padding: 15px;
      background-color: #f1f8ff;
      border-radius: 8px;
      border: 1px solid #c0d6ff;
    }
    /* New styles for profile photo */
    .profile-photo-container {
      display: flex;
      justify-content: center;
      margin-bottom: 15px;
    }
    .profile-photo {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .profile-info {
      text-align: center;
      margin-bottom: 15px;
    }
    .profile-name {
      font-size: 1.3rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .profile-details {
      color: #6c757d;
      margin-bottom: 10px;
    }
    .badge-siswa {
      background-color: #17a2b8;
      color: white;
      padding: 3px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
    }
    .badge-guru {
      background-color: #28a745;
      color: white;
      padding: 3px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
    }
    .badge-hadir {
      background-color: #28a745;
      color: white;
      padding: 3px 10px;
      border-radius: 15px;
      font-size: 0.9rem;
    }
    .badge-terlambat {
      background-color: #ffc107;
      color: #212529;
      padding: 3px 10px;
      border-radius: 15px;
      font-size: 0.9rem;
    }
    .time-info {
      display: flex;
      justify-content: space-around;
      margin: 15px 0;
      padding: 10px;
      background-color: #e9ecef;
      border-radius: 8px;
    }
    .time-item {
      text-align: center;
    }
    .time-label {
      font-size: 0.9rem;
      color: #6c757d;
    }
    .time-value {
      font-size: 1.1rem;
      font-weight: bold;
    }
    .wa-status {
      padding: 8px 12px;
      background-color: #25d366;
      color: white;
      border-radius: 5px;
      margin-top: 10px;
      font-size: 0.9rem;
    }
    .wa-status.error {
      background-color: #dc3545;
    }
    .wa-status.warning {
      background-color: #ffc107;
      color: #212529;
    }
    .foto-placeholder {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background-color: #e9ecef;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #6c757d;
      font-size: 2rem;
      border: 4px solid #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    @media (max-width: 1199px) {
      .digital-clock {
        font-size: 2rem;
      }
    }
    @media (max-width: 991px) {
      .motivation-column {
        margin-bottom: 20px;
      }
      .digital-clock {
        font-size: 1.8rem;
      }
      #reader {
        max-width: 500px;
        min-height: 350px;
      }
      .profile-photo {
        width: 100px;
        height: 100px;
      }
    }
    @media (max-width: 767px) {
      .scanner-column {
        margin-bottom: 20px;
      }
      .digital-clock {
        font-size: 1.6rem;
      }
      .scan-buttons {
        flex-direction: column;
        align-items: center;
      }
      .scan-buttons .btn {
        width: 100%;
        max-width: 200px;
      }
      .motivation-text {
        font-size: 1.1rem;
        padding: 15px;
      }
      #reader {
        max-width: 400px;
        min-height: 300px;
      }
    }
  </style>
</head>
<body class="container mt-4">
  <div class="card shadow">
    <div class="card-header text-white">
      <h2 class="mb-0"><i class="fas fa-qrcode"></i> Sistem Absensi Digital</h2>
    </div>
    <div class="card-body">
      <a href="dashboard.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

      <div class="row">
        <!-- Kolom kiri untuk jam digital dan motivasi -->
        <div class="col-lg-4 col-md-12 mb-4">
          <div class="motivation-column">
            <!-- Jam Digital -->
            <div class="digital-clock">
              <div id="clock">02:00:39</div>
              <div class="date-display" id="date">Kamis, 4 September 2025</div>
            </div>
            
            <!-- Pesan Motivasi -->
            <h4 class="motivation-title">
              <span><i class="fas fa-lightbulb"></i> Kata Motivasi</span>
            </h4>
            <div class="motivation-text">
              "Belajar tanpa disiplin hanyalah rutinitas, mengajar tanpa disiplin hanyalah formalitas. Dengan disiplin, keduanya menjadi bermakna."
              <div class="motivation-author">- Filosofi Pendidikan</div>
            </div>
            
            <!-- Recent Scans -->
            <div class="recent-scans">
              <h6><i class="fas fa-history"></i> Scan Terakhir</h6>
              <div id="recentScansList">
                <!-- Recent scans akan ditampilkan di sini -->
              </div>
            </div>
          </div>
        </div>
        
        <!-- Kolom tengah untuk scanner -->
        <div class="col-lg-4 col-md-6 scanner-column mb-4">
          <div class="scanner-wrapper">
            <!-- Pilihan Tipe Scanner -->
            <div class="scanner-type-selector">
              <label class="form-label"><strong><i class="fas fa-scanner"></i> Mode Scanner:</strong></label>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="scannerType" id="webcamScanner" value="webcam" checked>
                <label class="form-check-label" for="webcamScanner">
                  <i class="fas fa-camera"></i> Webcam
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="scannerType" id="externalScanner" value="external">
                <label class="form-check-label" for="externalScanner">
                  <i class="fas fa-barcode"></i> Scanner Eksternal
                </label>
              </div>
            </div>

            <!-- Status Scanner -->
            <div id="scannerStatus" class="scanner-status status-inactive">
              <i class="fas fa-power-off"></i> Scanner tidak aktif
            </div>

            <!-- Area Webcam Scanner -->
            <div id="webcam-scanner-section">
              <div id="reader" class="text-center"></div>
            </div>

            <!-- Area External Scanner -->
            <div id="external-scanner-section" class="external-scanner-section" style="display: none;">
              <div class="text-center mb-3">
                <i class="fas fa-barcode fa-3x text-primary mb-2"></i>
                <h5>Scanner Eksternal</h5>
                <p class="text-muted">Gunakan scanner barcode eksternal (seperti di Indomaret)</p>
              </div>
              <div class="mb-3">
                <input type="text" 
                       id="externalScannerInput" 
                       class="form-control external-scanner-input" 
                       placeholder="Scan dengan scanner eksternal..." 
                       autocomplete="off"
                       readonly>
                <div class="form-text">Scanner akan otomatis mendeteksi ketika kode discan</div>
              </div>
              
              <!-- Display scanned code -->
              <div id="scannedCodeDisplay" class="scanned-code-display" style="display: none;">
                <strong>Kode Terakhir:</strong> <span id="lastScannedCode"></span>
              </div>
              
              <!-- Manual Input Section -->
              <div class="manual-input-section">
                <h6><i class="fas fa-keyboard"></i> Input Manual</h6>
                <div class="input-group mb-2">
                  <input type="text" 
                         id="manualInput" 
                         class="form-control" 
                         placeholder="Masukkan NISN/NIP manual..."
                         autocomplete="off">
                  <button class="btn btn-primary" type="button" id="submitManual">
                    <i class="fas fa-paper-plane"></i> Kirim
                  </button>
                </div>
                <p class="text-muted small mb-0">
                  <i class="fas fa-info-circle"></i> Gunakan untuk input manual jika scanner bermasalah
                </p>
              </div>
            </div>
            
            <!-- Kontrol scanner -->
            <div class="scanner-controls w-100">
              <div class="scan-info">
                <p><strong>Mode Scan:</strong> QR Code Siswa (NISN) & Guru (NIP)</p>
                <p class="text-muted"><small>Pastikan QR Code dalam kondisi baik dan terlihat jelas</small></p>
              </div>

              <!-- Pilihan Kamera (hanya untuk webcam) -->
              <div class="camera-select mb-3" id="cameraSelectSection">
                <label for="cameraSelect" class="form-label"><i class="fas fa-camera"></i> Pilih Kamera:</label>
                <select id="cameraSelect" class="form-select">
                  <option value="default" selected>Sony Visual Communication Camera (05ca:183d)</option>
                  <option value="front">Kamera Depan</option>
                  <option value="back">Kamera Belakang</option>
                </select>
              </div>

              <div class="text-center mb-3">
                <div class="scan-buttons">
                  <button type="button" class="btn btn-success" id="startScanner">
                    <i class="fas fa-play"></i> Mulai Scan
                  </button>
                  <button type="button" class="btn btn-danger" id="stopScanner" disabled>
                    <i class="fas fa-stop"></i> Stop Scan
                  </button>
                  <button type="button" class="btn btn-warning" id="resetScanner">
                    <i class="fas fa-redo"></i> Reset
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Kolom kanan untuk hasil scan -->
        <div class="col-lg-4 col-md-6 result-column">
          <div class="card h-100">
            <div class="card-header text-white card-header-secondary d-flex justify-content-between align-items-center">
              <h4 class="mb-0"><i class="fas fa-check-circle"></i> Status Absensi Terbaru</h4>
              <button type="button" class="btn btn-sm btn-outline-light" id="clearResults">
                <i class="fas fa-trash"></i> Hapus Status
              </button>
            </div>
            <div class="card-body p-0">
              <div class="scan-result-container">
                <div id="result" class="single-result">
                  <div class="text-center text-muted">
                    <i class="fas fa-qrcode result-icon"></i>
                    <p>Belum ada hasil scan. Silakan scan QR Code untuk melakukan absensi.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Suara beep -->
      <audio id="beepSound" preload="auto">
        <source src="beep.mp3" type="audio/mpeg">
      </audio>
    </div>
  </div>

  <script>
    let html5QrcodeScanner = null;
    let isScanning = false;
    let currentCameraId = '';
    let currentScannerType = 'webcam';
    let lastScannedCode = '';
    let recentScans = [];
    let externalInputBuffer = '';
    let externalInputTimer = null;

    // Fungsi untuk update jam digital
    function updateClock() {
      const now = new Date();
      
      // Format waktu
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
      
      // Format tanggal
      const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      
      const day = days[now.getDay()];
      const date = now.getDate();
      const month = months[now.getMonth()];
      const year = now.getFullYear();
      
      document.getElementById('date').textContent = `${day}, ${date} ${month} ${year}`;
    }

    // Fungsi untuk update status scanner
    function updateScannerStatus(message, type = 'info') {
      const statusDiv = document.getElementById('scannerStatus');
      statusDiv.innerHTML = `<i class="fas fa-power-off"></i> ${message}`;
      
      // Clear existing classes
      statusDiv.className = 'scanner-status';
      
      // Add appropriate class
      if (type === 'active') {
        statusDiv.classList.add('status-active');
      } else if (type === 'inactive') {
        statusDiv.classList.add('status-inactive');
      } else if (type === 'external') {
        statusDiv.classList.add('status-external');
      }
    }

    // Fungsi untuk menampilkan kode yang discan
    function showScannedCode(code) {
      document.getElementById('scannedCodeDisplay').style.display = 'block';
      document.getElementById('lastScannedCode').textContent = code;
      
      // Auto-hide setelah 5 detik
      setTimeout(() => {
        document.getElementById('scannedCodeDisplay').style.display = 'none';
      }, 5000);
    }

    // Fungsi untuk menambahkan ke recent scans
    function addToRecentScans(code, status, message, nama, foto) {
      const now = new Date();
      const timeString = now.toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit'
      });
      
      const scanItem = {
        code: code,
        status: status,
        message: message,
        nama: nama,
        foto: foto,
        time: timeString,
        timestamp: now.getTime()
      };
      
      // Add to beginning of array
      recentScans.unshift(scanItem);
      
      // Keep only last 10 scans
      if (recentScans.length > 10) {
        recentScans.pop();
      }
      
      updateRecentScansDisplay();
    }

    // Fungsi untuk update display recent scans
    function updateRecentScansDisplay() {
      const container = document.getElementById('recentScansList');
      
      if (recentScans.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Belum ada scan</p>';
        return;
      }
      
      let html = '';
      recentScans.forEach(scan => {
        const statusClass = scan.status === 'success' ? 'success' : 
                          scan.status === 'error' ? 'error' : 'info';
        
        html += `
          <div class="recent-scan-item ${statusClass}">
            <div class="d-flex align-items-center mb-2">
              ${scan.foto && scan.foto !== 'assets/images/default-avatar.png' ? 
                `<img src="${scan.foto}" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">` :
                `<div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #e9ecef;">
                  <i class="fas fa-user text-muted"></i>
                </div>`
              }
              <div>
                <strong class="d-block">${scan.nama || scan.code}</strong>
                <small class="text-muted">${scan.time}</small>
              </div>
            </div>
            <div class="small text-truncate">${scan.message.substring(0, 50)}...</div>
          </div>
        `;
      });
      
      container.innerHTML = html;
    }

    // Event listener untuk perubahan tipe scanner
    document.querySelectorAll('input[name="scannerType"]').forEach(radio => {
      radio.addEventListener('change', function() {
        currentScannerType = this.value;
        switchToScannerMode(currentScannerType);
      });
    });

    // Event listener untuk perubahan kamera
    document.getElementById('cameraSelect').addEventListener('change', function() {
      if (isScanning && currentScannerType === 'webcam') {
        stopScanner();
        setTimeout(startScanner, 500);
      }
    });

    // Event listener untuk scanner external input
    document.getElementById('externalScannerInput').addEventListener('keydown', function(e) {
      // Barcode scanner biasanya mengirim karakter satu per satu dengan cepat
      if (e.key === 'Enter') {
        e.preventDefault();
        processScannedCode(externalInputBuffer);
        externalInputBuffer = '';
        this.value = '';
      } else if (e.key.length === 1) {
        // Tambahkan karakter ke buffer
        externalInputBuffer += e.key;
        
        // Tampilkan di input field
        this.value = externalInputBuffer;
        
        // Reset timer
        if (externalInputTimer) {
          clearTimeout(externalInputTimer);
        }
        
        // Set timer untuk auto-process jika tidak ada Enter
        externalInputTimer = setTimeout(() => {
          if (externalInputBuffer.length >= 6) {
            processScannedCode(externalInputBuffer);
            externalInputBuffer = '';
            this.value = '';
          }
        }, 100);
      }
    });

    // Event listener untuk input manual
    document.getElementById('submitManual').addEventListener('click', function() {
      const manualInput = document.getElementById('manualInput');
      const value = manualInput.value.trim();
      
      if (value.length > 5) {
        processQRCode(value);
        manualInput.value = '';
        manualInput.focus();
      } else {
        addResultMessage('Input terlalu pendek. NISN/NIP minimal 6 digit.', 'warning');
      }
    });

    // Event listener untuk Enter key pada manual input
    document.getElementById('manualInput').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        const value = this.value.trim();
        if (value.length > 5) {
          processQRCode(value);
          this.value = '';
        } else {
          addResultMessage('Input terlalu pendek. NISN/NIP minimal 6 digit.', 'warning');
        }
      }
    });

    document.getElementById('startScanner').addEventListener('click', startScanner);
    document.getElementById('stopScanner').addEventListener('click', stopScanner);
    document.getElementById('resetScanner').addEventListener('click', resetScanner);
    document.getElementById('clearResults').addEventListener('click', clearResults);

    // Fungsi untuk handle perubahan tipe scanner
    function switchToScannerMode(mode) {
      if (mode === 'webcam') {
        document.getElementById('webcam-scanner-section').style.display = 'block';
        document.getElementById('external-scanner-section').style.display = 'none';
        document.getElementById('cameraSelectSection').style.display = 'block';
        
        updateScannerStatus('Webcam scanner siap. Klik "Mulai Scan" untuk memulai.', 'inactive');
        
        if (isScanning) {
          stopScanner();
          setTimeout(startScanner, 500);
        }
      } else {
        document.getElementById('webcam-scanner-section').style.display = 'none';
        document.getElementById('external-scanner-section').style.display = 'block';
        document.getElementById('cameraSelectSection').style.display = 'none';
        
        if (isScanning) {
          stopScanner();
        }
        
        setTimeout(() => {
          document.getElementById('externalScannerInput').focus();
        }, 100);
        
        updateScannerStatus('Scanner eksternal aktif. Scan QR Code untuk langsung absensi.', 'external');
      }
    }

    async function startScanner() {
      if (isScanning || currentScannerType !== 'webcam') return;

      try {
        document.getElementById('reader').innerHTML = '';
        document.getElementById('startScanner').disabled = true;
        document.getElementById('stopScanner').disabled = false;
        document.getElementById('resetScanner').disabled = false;
        
        html5QrcodeScanner = new Html5QrcodeScanner(
          "reader",
          { 
            fps: 10, 
            qrbox: { 
              width: 300,
              height: 300 
            },
            aspectRatio: 1.777778
          },
          false
        );
        
        await html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        isScanning = true;
        
        document.getElementById('reader').classList.add('scanner-active');
        updateScannerStatus('Scanner webcam aktif. Arahkan kamera ke QR Code.', 'active');
        
      } catch (error) {
        console.error("Error memulai scanner:", error);
        addResultMessage('Error memulai scanner: ' + error.message, 'error');
        updateScannerStatus('Error memulai scanner', 'inactive');
        document.getElementById('startScanner').disabled = false;
        document.getElementById('stopScanner').disabled = true;
      }
    }

    async function stopScanner() {
      if (!isScanning || currentScannerType !== 'webcam') return;
      
      try {
        if (html5QrcodeScanner) {
          await html5QrcodeScanner.clear();
        }
        document.getElementById('reader').classList.remove('scanner-active');
        document.getElementById('startScanner').disabled = false;
        document.getElementById('stopScanner').disabled = true;
        isScanning = false;
        
        updateScannerStatus('Scanner webcam dihentikan.', 'inactive');
      } catch (error) {
        console.error("Error menghentikan scanner:", error);
      }
    }

    function processScannedCode(code) {
      console.log("Kode discan (Eksternal):", code);
      
      showScannedCode(code);
      processQRCode(code);
      
      setTimeout(() => {
        document.getElementById('externalScannerInput').focus();
      }, 100);
    }

    function resetScanner() {
      if (currentScannerType === 'webcam') {
        stopScanner();
      } else {
        externalInputBuffer = '';
        document.getElementById('externalScannerInput').value = '';
        document.getElementById('externalScannerInput').focus();
      }
      clearResults();
      updateScannerStatus('Scanner direset.', 'inactive');
    }

    function clearResults() {
      const resultDiv = document.getElementById("result");
      resultDiv.innerHTML = `
        <div class="text-center text-muted">
          <i class="fas fa-qrcode result-icon"></i>
          <p>Belum ada hasil scan. Silakan scan QR Code untuk melakukan absensi.</p>
        </div>
      `;
    }

    function processQRCode(qrMessage) {
      console.log("QR Code diproses:", qrMessage);
      
      lastScannedCode = qrMessage;
      
      // Cek format kode
      if (!/^\d+$/.test(qrMessage)) {
        const errorMsg = 'QR Code tidak valid. Harus berisi angka saja.';
        addResultMessage(errorMsg, 'error');
        addToRecentScans(qrMessage, 'error', errorMsg, '', '');
        playBeepSound();
        return;
      }
      
      // Tampilkan loading dengan foto default
      const loadingHtml = `
        <div class="scan-result-item info">
          <div class="profile-photo-container">
            <div class="foto-placeholder">
              <i class="fas fa-spinner fa-spin"></i>
            </div>
          </div>
          <div class="result-title">Memproses...</div>
          <div class="result-message">Memproses absensi untuk kode: <strong>${qrMessage}</strong></div>
          <div class="result-time mt-2"><small>Waktu: ${new Date().toLocaleTimeString()}</small></div>
        </div>
      `;
      
      const result = document.getElementById("result");
      result.innerHTML = loadingHtml;
      
      // Kirim ke endpoint rekam_absen_wa_api.php
      fetch('rekam_absen_wa_api.php?code=' + encodeURIComponent(qrMessage))
        .then(response => {
          const contentType = response.headers.get('content-type');
          if (contentType && contentType.includes('text/html')) {
            return response.text().then(text => {
              throw new Error('Server mengembalikan HTML bukan JSON. Mungkin ada error PHP.');
            });
          }
          return response.json();
        })
        .then(data => {
          if (data.status && data.message) {
            // Tampilkan data dengan foto
            addResultWithPhoto(data, qrMessage);
            addToRecentScans(qrMessage, data.status, data.message, data.nama || '', data.foto || '');
          } else {
            const errorMsg = 'Response tidak valid dari server: ' + JSON.stringify(data);
            addResultMessage(errorMsg, 'error');
            addToRecentScans(qrMessage, 'error', errorMsg, '', '');
          }
          playBeepSound();
        })
        .catch(error => {
          console.error('Error:', error);
          const errorMsg = 'Error: ' + error.message;
          addResultMessage(errorMsg, 'error');
          addToRecentScans(qrMessage, 'error', errorMsg, '', '');
          playBeepSound();
        });
    }

    function addResultWithPhoto(data, code = '') {
      const result = document.getElementById("result");
      
      let icon = 'fa-info-circle';
      let title = 'Informasi';
      let badgeClass = '';
      
      switch(data.status) {
        case 'success':
          icon = 'fa-check-circle';
          title = 'Absensi Berhasil';
          badgeClass = 'success';
          break;
        case 'warning':
          icon = 'fa-exclamation-triangle';
          title = 'Peringatan';
          badgeClass = 'warning';
          break;
        case 'error':
          icon = 'fa-times-circle';
          title = 'Error';
          badgeClass = 'error';
          break;
        default:
          icon = 'fa-info-circle';
          title = 'Informasi';
          badgeClass = 'info';
      }
      
      // Tentukan badge tipe
      const typeBadge = data.tipe === 'siswa' ? '<span class="badge-siswa ms-2"><i class="fas fa-user-graduate"></i> Siswa</span>' : 
                        data.tipe === 'guru' ? '<span class="badge-guru ms-2"><i class="fas fa-chalkboard-teacher"></i> Guru</span>' : '';
      
      // Tentukan badge status kehadiran
      let statusBadge = '';
      if (data.status_kehadiran) {
        if (data.status_kehadiran.includes('Tepat')) {
          statusBadge = '<span class="badge-hadir ms-2"><i class="fas fa-clock"></i> Tepat Waktu</span>';
        } else if (data.status_kehadiran.includes('Terlambat')) {
          statusBadge = '<span class="badge-terlambat ms-2"><i class="fas fa-clock"></i> Terlambat</span>';
        }
      }
      
      // Handle WA status
      let waStatusHtml = '';
      if (data.message.includes('WA berhasil')) {
        waStatusHtml = '<div class="wa-status"><i class="fab fa-whatsapp"></i> Notifikasi WA berhasil dikirim</div>';
      } else if (data.message.includes('WA tidak tersedia')) {
        waStatusHtml = '<div class="wa-status warning"><i class="fab fa-whatsapp"></i> Nomor WA tidak tersedia</div>';
      } else if (data.message.includes('Gagal kirim WA')) {
        waStatusHtml = '<div class="wa-status error"><i class="fab fa-whatsapp"></i> Gagal mengirim WA</div>';
      }
      
      // Format waktu
      let timeInfoHtml = '';
      if (data.jam_masuk && data.jam_pulang) {
        timeInfoHtml = `
          <div class="time-info">
            <div class="time-item">
              <div class="time-label">Masuk</div>
              <div class="time-value">${data.jam_masuk}</div>
            </div>
            <div class="time-item">
              <div class="time-label">Pulang</div>
              <div class="time-value">${data.jam_pulang}</div>
            </div>
          </div>
        `;
      } else if (data.jam) {
        timeInfoHtml = `
          <div class="time-info">
            <div class="time-item">
              <div class="time-label">Jam Absen</div>
              <div class="time-value">${data.jam}</div>
            </div>
          </div>
        `;
      }
      
      // Foto atau avatar placeholder
      let fotoHtml = '';
      if (data.foto && data.foto !== 'assets/images/default-avatar.png') {
        fotoHtml = `<img src="${data.foto}" class="profile-photo" alt="Foto ${data.nama}" onerror="this.onerror=null; this.src='assets/images/default-avatar.png';">`;
      } else {
        fotoHtml = `
          <div class="foto-placeholder">
            <i class="fas fa-user"></i>
          </div>
        `;
      }
      
      const resultHtml = `
        <div class="scan-result-item ${badgeClass}">
          <div class="profile-photo-container">
            ${fotoHtml}
          </div>
          
          <div class="profile-info">
            <div class="profile-name">
              ${data.nama || 'Tidak diketahui'}
              ${typeBadge}
              ${statusBadge}
            </div>
            ${data.kelas ? `<div class="profile-details">Kelas: ${data.kelas}</div>` : ''}
          </div>
          
          ${timeInfoHtml}
          
          <div class="result-message">${data.message.replace(/\n/g, '<br>')}</div>
          
          ${waStatusHtml}
          
          ${code ? `<div class="result-details mt-3">Kode: <strong>${code}</strong></div>` : ''}
          <div class="result-time mt-2"><small><i class="far fa-clock"></i> ${new Date().toLocaleTimeString()}</small></div>
        </div>
      `;
      
      result.innerHTML = resultHtml;
    }

    function addResultMessage(message, type = 'info', code = '') {
      const result = document.getElementById("result");
      
      let icon = 'fa-info-circle';
      let title = 'Informasi';
      
      switch(type) {
        case 'success':
          icon = 'fa-check-circle';
          title = 'Absensi Berhasil';
          break;
        case 'warning':
          icon = 'fa-exclamation-triangle';
          title = 'Peringatan';
          break;
        case 'error':
          icon = 'fa-times-circle';
          title = 'Error';
          break;
        default:
          icon = 'fa-info-circle';
          title = 'Informasi';
      }
      
      result.innerHTML = `
        <div class="scan-result-item ${type}">
          <div class="result-icon text-${type}">
            <i class="fas ${icon}"></i>
          </div>
          <div class="result-title">${title}</div>
          <div class="result-message">${message.replace(/\n/g, '<br>')}</div>
          ${code ? `<div class="result-details mt-3">Kode: <strong>${code}</strong></div>` : ''}
          <div class="result-time mt-2"><small>Waktu: ${new Date().toLocaleTimeString()}</small></div>
        </div>
      `;
    }

    function onScanSuccess(qrMessage) {
      processQRCode(qrMessage);
    }

    function onScanFailure(error) {
      // Abaikan error scan yang umum terjadi
      if (!error.includes('NotFoundException')) {
        console.log("Scan attempt:", error);
      }
    }

    function playBeepSound() {
      const beepSound = document.getElementById("beepSound");
      if (beepSound) {
        beepSound.currentTime = 0;
        beepSound.play().catch(e => console.log("Error memainkan suara:", e));
      }
    }

    // Inisialisasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      updateClock();
      setInterval(updateClock, 1000);
      
      // Default ke scanner eksternal
      switchToScannerMode('external');
      
      setTimeout(() => {
        document.getElementById('externalScannerInput').focus();
      }, 500);
      
      updateRecentScansDisplay();
    });

    // Deteksi perubahan visibilitas halaman
    document.addEventListener('visibilitychange', function() {
      if (document.hidden) {
        if (isScanning) {
          stopScanner();
        }
      } else {
        if (currentScannerType === 'external') {
          document.getElementById('externalScannerInput').focus();
        }
      }
    });

    // Deteksi klik di mana saja untuk fokus ke input scanner
    document.addEventListener('click', function(e) {
      if (currentScannerType === 'external' && 
          !e.target.closest('#external-scanner-section') &&
          !e.target.closest('#externalScanner')) {
        document.getElementById('externalScannerInput').focus();
      }
    });
  </script>
</body>
</html>