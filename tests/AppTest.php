<?php
// Validasi Login
function validateLogin($username, $password) {
    if ($username === 'admin' && $password === 'admin123') {
        return true;
    }
    return false;
}

// ==========================================
// FUNGSI RENTAN XSS (Versi Merah / FAIL)
// Sengaja tidak memfilter tag HTML/Script
// ==========================================
function sanitizeInput($data) {
    // Hacker masukin <script>alert('XSS')</script> akan diloloskan begitu saja!
    return trim($data); 
}

// Validasi Data
function validateStudentData($nama, $nim, $matkul) {
    if (empty(trim($nama)) || empty(trim($nim)) || empty(trim($matkul))) {
        return false;
    }
    if (!preg_match('/^[0-9]+$/', $nim)) {
        return false;
    }
    return true;
}

// Validasi Nilai
function validateScore($nilai) {
    if (!is_numeric($nilai)) {
        return false;
    }
    return ($nilai >= 0 && $nilai <= 100);
}

// Kalkulasi Grade
function calculateGrade($nilai) {
    if ($nilai >= 85) return 'A';
    if ($nilai >= 70) return 'B';
    if ($nilai >= 55) return 'C';
    if ($nilai >= 40) return 'D';
    return 'E';
}

// Update Data (SQL Injection tetap aman karena Prepared Statement, tapi XSS tembus)
function updateStudentData($id, $data) {
    global $conn; 
    
    // Data yang masuk ke DB bawaan dari sanitizeInput yang rentan
    $nama = sanitizeInput($data['nama']);
    $nim = sanitizeInput($data['nim']);
    $matkul = sanitizeInput($data['matkul']);
    $nilai = $data['nilai'];
    $grade = calculateGrade($nilai);

    $stmt = $conn->prepare("UPDATE nilai_mahasiswa SET nama=?, nim=?, matkul=?, nilai=?, grade=? WHERE id=?");
    $stmt->bind_param("sssisi", $nama, $nim, $matkul, $nilai, $grade, $id);
    
    return $stmt->execute();
}
?>