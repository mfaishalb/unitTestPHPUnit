<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

// --- Proses Login ---
if (isset($_POST['login'])) {
    if (validateLogin($_POST['username'], $_POST['password'])) {
        $_SESSION['is_logged_in'] = true;
    } else {
        $error = "Login Gagal! Username atau Password salah.";
    }
}

// --- Proses Tambah Data ---
if (isset($_POST['tambah'])) {
    $nama = sanitizeInput($_POST['nama']);
    $nim = sanitizeInput($_POST['nim']);
    $matkul = sanitizeInput($_POST['matkul']);
    $nilai = $_POST['nilai'];

    if (validateStudentData($nama, $nim, $matkul) && validateScore($nilai)) {
        $grade = calculateGrade($nilai);
        $stmt = $conn->prepare("INSERT INTO nilai_mahasiswa (nama, nim, matkul, nilai, grade) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $nama, $nim, $matkul, $nilai, $grade);
        
        if($stmt->execute()){
            $success_msg = "Data berhasil ditambah secara aman!";
        }
    } else {
        $error_msg = "Data tidak valid! Cek form, NIM wajib angka, Nilai 0-100.";
    }
}

// --- Proses Logout ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Nilai Mahasiswa</title>
    <style>
        :root {
            --bg-dark: #0f172a;
            --panel-bg: #1e293b;
            --text-light: #f8fafc;
            --accent-cyan: #06b6d4;
            --accent-blue: #3b82f6;
            --border-color: #334155;
            --error: #ef4444;
            --success: #10b981;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        .panel {
            background-color: var(--panel-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        h2 {
            color: var(--accent-cyan);
            margin-top: 0;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #cbd5e1;
            font-size: 0.9rem;
        }

        input[type="text"], 
        input[type="password"], 
        input[type="number"] {
            width: 100%;
            padding: 10px;
            background-color: var(--bg-dark);
            border: 1px solid var(--border-color);
            color: var(--text-light);
            border-radius: 4px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-cyan);
            box-shadow: 0 0 5px rgba(6, 182, 212, 0.3);
        }

        button {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-cyan));
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            letter-spacing: 0.5px;
            transition: opacity 0.3s, transform 0.1s;
        }

        button:hover {
            opacity: 0.9;
        }

        button:active {
            transform: scale(0.98);
        }

        .alert {
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .alert.error { background-color: rgba(239, 68, 68, 0.1); color: var(--error); border: 1px solid var(--error); }
        .alert.success { background-color: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid var(--success); }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: rgba(6, 182, 212, 0.1);
            color: var(--accent-cyan);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .header-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid var(--error);
            color: var(--error);
            padding: 6px 12px;
            font-size: 0.8rem;
        }
        .logout-btn:hover { background: var(--error); color: white; }
    </style>
</head>
<body>

<div class="container">

    <?php if (!isset($_SESSION['is_logged_in'])): ?>
        <div class="panel" style="max-width: 400px; margin: 50px auto;">
            <h2 style="text-align: center;">System Access</h2>
            <?php if(isset($error)) echo "<div class='alert error'>$error</div>"; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" style="width: 100%;">AUTHENTICATE</button>
            </form>
        </div>

    <?php else: ?>
        <div class="panel">
            <div class="header-action">
                <h2>Input Data Nilai</h2>
                <a href="?logout=true"><button class="logout-btn">LOGOUT</button></a>
            </div>

            <?php 
                if(isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; 
                if(isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; 
            ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Mata Kuliah</label>
                    <input type="text" name="matkul" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Nilai (0-100)</label>
                    <input type="number" name="nilai" required>
                </div>
                <button type="submit" name="tambah">SIMPAN DATA</button>
            </form>
        </div>

        <div class="panel">
            <h2>Database Record (GET)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Mata Kuliah</th>
                        <th>Nilai</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM nilai_mahasiswa ORDER BY id DESC");
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Untuk screenshot XSS rentan, pastikan functions.php pakai versi sanitizeInput yang diretas
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['nim']}</td>
                                    <td>{$row['matkul']}</td>
                                    <td>{$row['nilai']}</td>
                                    <td><strong>{$row['grade']}</strong></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; color:#64748b;'>Belum ada data nilai.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

</body>
</html>