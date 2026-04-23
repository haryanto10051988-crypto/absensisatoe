<?php
session_start();
include 'config.php';

$user = mysqli_real_escape_string($conn, $_POST['username']);
$pass = md5($_POST['password']);
$selected_role = isset($_POST['selected_role']) ? $_POST['selected_role'] : 'siswa';

// Debug log
error_log("Login attempt - Username: $user, Role selected: $selected_role");

// 1. CEK DI TABEL USERS
$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass' LIMIT 1");

if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
    
    // Validasi role
    if ($data['role'] === $selected_role || $selected_role === 'all') {
        $_SESSION['username'] = $user;
        $_SESSION['role'] = $data['role'];
        $_SESSION['nama'] = $data['nama'] ?? '';
        $_SESSION['user_id'] = $data['id'];

        // Redirect berdasarkan role
        switch ($data['role']) {
            case 'admin':
                header("Location: dashboard.php");
                exit;
                
            case 'guru':
                // Ambil data guru
                $qGuru = mysqli_query($conn, "SELECT * FROM guru WHERE nip='$user' LIMIT 1");
                if ($rowGuru = mysqli_fetch_assoc($qGuru)) {
                    $_SESSION['guru_id'] = $rowGuru['id'];
                    $_SESSION['nama_guru'] = $rowGuru['nama'];
                    $_SESSION['mapel'] = $rowGuru['mapel'];
                    $_SESSION['nama_lengkap'] = $rowGuru['nama'];
                }
                header("Location: dashboard_guru_piket.php");
                exit;
                
            case 'wali_kelas':
                // Ambil data wali kelas
                $qWali = mysqli_query($conn, "SELECT * FROM wali_kelas WHERE nip_wali='$user' LIMIT 1");
                if ($rowWali = mysqli_fetch_assoc($qWali)) {
                    $_SESSION['wali_id'] = $rowWali['id'];
                    $_SESSION['kelas_diampu'] = $rowWali['kelas'];
                    $_SESSION['nama_wali'] = $rowWali['nama_wali'];
                    $_SESSION['nip_wali'] = $rowWali['nip_wali'];
                    $_SESSION['nama_lengkap'] = $rowWali['nama_wali'];
                }
                header("Location: dashboard_wali_kelas.php");
                exit;
                
            case 'siswa':
                // Ambil data siswa
                $qSiswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$user' LIMIT 1");
                if ($rowSiswa = mysqli_fetch_assoc($qSiswa)) {
                    $_SESSION['siswa_id'] = $rowSiswa['id'];
                    $_SESSION['nama_siswa'] = $rowSiswa['nama'];
                    $_SESSION['kelas_siswa'] = $rowSiswa['kelas'];
                    $_SESSION['nis'] = $rowSiswa['nis'];
                    $_SESSION['nisn'] = $rowSiswa['nisn'];
                    $_SESSION['nama_lengkap'] = 'Wali dari ' . $rowSiswa['nama'];
                }
                header("Location: dashboard_siswa.php");
                exit;
        }
    } else {
        // Role tidak sesuai
        header("Location: index.php?error=role");
        exit;
    }
}

// 2. FALLBACK: Cek berdasarkan role
$valid = false;

// Cek sebagai Admin
if ($user === 'admin' && $_POST['password'] === 'admin123' && $selected_role === 'admin') {
    $_SESSION['username'] = 'admin';
    $_SESSION['role'] = 'admin';
    $_SESSION['nama_lengkap'] = 'Administrator';
    
    // Simpan ke tabel users jika belum ada
    $cekAdmin = mysqli_query($conn, "SELECT * FROM users WHERE username='admin'");
    if (mysqli_num_rows($cekAdmin) == 0) {
        mysqli_query($conn, "INSERT INTO users (username, password, nama, role) 
                           VALUES ('admin', MD5('admin123'), 'Administrator', 'admin')");
    }
    
    header("Location: dashboard.php");
    exit;
}

// Cek sebagai Guru Piket
if ($selected_role === 'guru') {
    $qGuru = mysqli_query($conn, "SELECT * FROM guru WHERE nip='$user' LIMIT 1");
    if (mysqli_num_rows($qGuru) > 0) {
        $guru = mysqli_fetch_assoc($qGuru);
        
        // Validasi password (MD5 atau plain)
        if ($guru['password'] === $pass || $pass === md5($user) || $_POST['password'] === $user) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = 'guru';
            $_SESSION['guru_id'] = $guru['id'];
            $_SESSION['nama_guru'] = $guru['nama'];
            $_SESSION['mapel'] = $guru['mapel'];
            $_SESSION['nama_lengkap'] = $guru['nama'];
            
            // Simpan ke tabel users
            $hashed_password = md5($user);
            $cekUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
            if (mysqli_num_rows($cekUser) == 0) {
                mysqli_query($conn, "INSERT INTO users (username, password, nama, role) 
                                   VALUES ('$user', '$hashed_password', '{$guru['nama']}', 'guru')");
            }
            
            header("Location: dashboard_guru_piket.php");
            exit;
        }
    }
}

// Cek sebagai Wali Kelas
if ($selected_role === 'wali_kelas') {
    $qWali = mysqli_query($conn, "SELECT * FROM wali_kelas WHERE nip_wali='$user' LIMIT 1");
    if (mysqli_num_rows($qWali) > 0) {
        $wali = mysqli_fetch_assoc($qWali);
        
        // Validasi password
        if ($wali['password'] === $pass || $pass === md5($user) || $_POST['password'] === $user) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = 'wali_kelas';
            $_SESSION['wali_id'] = $wali['id'];
            $_SESSION['kelas_diampu'] = $wali['kelas'];
            $_SESSION['nama_wali'] = $wali['nama_wali'];
            $_SESSION['nip_wali'] = $wali['nip_wali'];
            $_SESSION['nama_lengkap'] = $wali['nama_wali'];
            
            // Simpan ke tabel users
            $hashed_password = md5($user);
            $cekUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
            if (mysqli_num_rows($cekUser) == 0) {
                mysqli_query($conn, "INSERT INTO users (username, password, nama, role) 
                                   VALUES ('$user', '$hashed_password', '{$wali['nama_wali']}', 'wali_kelas')");
            }
            
            header("Location: dashboard_wali_kelas.php");
            exit;
        }
    }
}

// Cek sebagai Siswa (Wali Murid)
if ($selected_role === 'siswa') {
    $qSiswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$user' LIMIT 1");
    if (mysqli_num_rows($qSiswa) > 0) {
        $siswa = mysqli_fetch_assoc($qSiswa);
        
        // Validasi password
        $valid = false;
        if ($pass === md5($user) || $_POST['password'] === $user) {
            $valid = true;
        }
        
        // Cek di tabel users
        $qUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
        if (mysqli_num_rows($qUser) > 0) {
            $valid = true;
        }
        
        if ($valid) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = 'siswa';
            $_SESSION['siswa_id'] = $siswa['id'];
            $_SESSION['nama_siswa'] = $siswa['nama'];
            $_SESSION['kelas_siswa'] = $siswa['kelas'];
            $_SESSION['nis'] = $siswa['nis'];
            $_SESSION['nisn'] = $siswa['nisn'];
            $_SESSION['nama_lengkap'] = 'Wali dari ' . $siswa['nama'];
            
            // Simpan ke tabel users
            $hashed_password = md5($user);
            $cekUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
            if (mysqli_num_rows($cekUser) == 0) {
                mysqli_query($conn, "INSERT INTO users (username, password, nama, role) 
                                   VALUES ('$user', '$hashed_password', 'Wali dari {$siswa['nama']}', 'siswa')");
            }
            
            header("Location: dashboard_siswa.php");
            exit;
        }
    }
}

// Login gagal
header("Location: index.php?error=invalid");
exit;
?>