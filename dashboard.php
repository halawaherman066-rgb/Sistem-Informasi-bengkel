<?php
require_once "koneksi.php";
require_once "auth.php";

wajib_login();

// Menghitung jumlah data
$jumlah = [];

$tabelData = [
    "pelanggan",
    "kendaraan",
    "mekanik",
    "layanan",
    "sparepart",
    "servis"
];

foreach ($tabelData as $tabel) {
    $jumlah[$tabel] = (int) $pdo
        ->query("SELECT COUNT(*) FROM `$tabel`")
        ->fetchColumn();
}

// Menu dashboard
$menu = [
    "pelanggan" => ["Pelanggan", "👥"],
    "kendaraan" => ["Kendaraan", "🚗"],
    "mekanik" => ["Mekanik", "🔧"],
    "layanan" => ["Layanan", "🛠️"],
    "sparepart" => ["Sparepart", "📦"],
    "servis" => ["Servis", "📋"],
    "pembayaran" => ["Pembayaran", "💳"]
];

$username = $_SESSION["username"] ?? "Admin";
$role = $_SESSION["role"] ?? "Admin";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Sistem Informasi Bengkel</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

/* Layout utama */
.container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #172554;
    color: white;
    padding: 25px 18px;
}

.logo {
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 35px;
}

.logo span {
    color: #60a5fa;
}

.menu-title {
    font-size: 12px;
    color: #94a3b8;
    margin: 20px 10px 12px;
}

.sidebar a {
    display: block;
    color: #dbeafe;
    text-decoration: none;
    padding: 13px 14px;
    margin-bottom: 7px;
    border-radius: 9px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #2563eb;
    color: white;
    transform: translateX(4px);
}

/* Konten */
.main {
    flex: 1;
    min-width: 0;
}

/* Header */
.header {
    background: white;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.header h2 {
    font-size: 22px;
    color: #172554;
}

.profile {
    color: #475569;
    font-size: 14px;
}

/* Isi dashboard */
.content {
    padding: 30px;
}

.welcome {
    margin-bottom: 25px;
}

.welcome h2 {
    font-size: 26px;
    margin-bottom: 8px;
    color: #172554;
}

.welcome p {
    color: #64748b;
}

/* Statistik */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 23px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    border-left: 5px solid #2563eb;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.10);
}

.card-icon {
    font-size: 30px;
    margin-bottom: 12px;
}

.card h3 {
    color: #64748b;
    font-size: 15px;
    font-weight: normal;
}

.card .number {
    font-size: 32px;
    font-weight: bold;
    color: #1d4ed8;
    margin-top: 8px;
}

/* Menu data */
.menu-box {
    margin-top: 35px;
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.menu-box h3 {
    margin-bottom: 20px;
    color: #172554;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
    gap: 15px;
}

.menu-item {
    text-decoration: none;
    color: #334155;
    padding: 20px 10px;
    text-align: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    transition: 0.3s;
}

.menu-item:hover {
    background: #dbeafe;
    border-color: #2563eb;
    transform: translateY(-4px);
}

.menu-item span {
    display: block;
    font-size: 30px;
    margin-bottom: 10px;
}

/* Footer */
.footer {
    text-align: center;
    padding: 25px;
    color: #94a3b8;
    font-size: 13px;
}

/* Tampilan HP */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
    }

    .sidebar a {
        display: inline-block;
        margin: 3px;
        padding: 10px;
    }

    .header {
        padding: 17px;
    }

    .content {
        padding: 18px;
    }

    .header h2 {
        font-size: 17px;
    }

    .profile {
        font-size: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            🔧 BENGKEL<span>PRO</span>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">🏠 Dashboard</a>

        <p class="menu-title">PENGELOLAAN DATA</p>

        <?php foreach ($menu as $tabel => $item): ?>
            <a href="data.php?tabel=<?= urlencode($tabel) ?>">
                <?= $item[1] ?> <?= htmlspecialchars($item[0]) ?>
            </a>
        <?php endforeach; ?>

        <p class="menu-title">AKUN</p>

        <a href="logout.php">🚪 Logout</a>

    </aside>

    <!-- KONTEN UTAMA -->
    <div class="main">

        <header class="header">

            <h2>Dashboard</h2>

            <div class="profile">
                👤 <?= htmlspecialchars($username) ?>
                (<?= htmlspecialchars($role) ?>)
            </div>

        </header>

        <main class="content">

            <div class="welcome">
                <h2>Selamat Datang! 👋</h2>
                <p>
                    Selamat datang di Sistem Informasi Bengkel.
                    Kelola seluruh aktivitas bengkel dengan mudah.
                </p>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="grid">

                <?php
                $ikon = [
                    "pelanggan" => "👥",
                    "kendaraan" => "🚗",
                    "mekanik" => "🔧",
                    "layanan" => "🛠️",
                    "sparepart" => "📦",
                    "servis" => "📋"
                ];

                foreach ($jumlah as $nama => $nilai):
                ?>

                <div class="card">

                    <div class="card-icon">
                        <?= $ikon[$nama] ?>
                    </div>

                    <h3><?= ucfirst($nama) ?></h3>

                    <div class="number">
                        <?= $nilai ?>
                    </div>

                </div>

                <?php endforeach; ?>

            </div>

            <!-- MENU DATA -->
            <div class="menu-box">

                <h3>📂 Menu Pengelolaan Data</h3>

                <div class="menu-grid">

                    <?php foreach ($menu as $tabel => $item): ?>

                    <a class="menu-item"
                       href="data.php?tabel=<?= urlencode($tabel) ?>">

                        <span><?= $item[1] ?></span>

                        <?= htmlspecialchars($item[0]) ?>

                    </a>

                    <?php endforeach; ?>

                </div>

            </div>

        </main>

        <footer class="footer">
            © 2026 Sistem Informasi Bengkel.
            Semua Hak Dilindungi.
        </footer>

    </div>

</div>

</body>
</html>