<?php
require_once "koneksi.php";
require_once "auth.php";
wajib_admin();

$konfigurasi = [
 "pelanggan" => ["id_pelanggan","nama","no_hp","alamat"],
 "kendaraan" => ["id_kendaraan","id_pelanggan","nomor_polisi","merek","tipe","tahun"],
 "mekanik" => ["id_mekanik","nama_mekanik","no_hp","alamat"],
 "layanan" => ["id_layanan","nama_layanan","harga"],
 "sparepart" => ["id_sparepart","nama_sparepart","stok","harga"],
 "servis" => ["id_servis","id_kendaraan","id_mekanik","tanggal_servis","keluhan","status"],
 "pembayaran" => ["id_pembayaran","id_servis","tanggal_bayar","total_bayar","metode_bayar"]
];
$tabel = $_GET["tabel"] ?? "pelanggan";
if (!isset($konfigurasi[$tabel])) exit("Tabel tidak dikenal.");
$kolom = $konfigurasi[$tabel];
$pk = $kolom[0];

if (isset($_GET["hapus"])) {
    $stmt = $pdo->prepare("DELETE FROM `$tabel` WHERE `$pk`=?");
    try { $stmt->execute([(int)$_GET["hapus"]]); }
    catch (PDOException $e) { $pesan = "Data tidak dapat dihapus karena masih digunakan tabel lain."; }
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = array_slice($kolom, 1);
    $values = [];
    foreach ($fields as $field) $values[] = trim($_POST[$field] ?? "");
    $id = $_POST["id"] ?? "";
    try {
        if ($id !== "") {
            $set = implode(",", array_map(fn($f)=>"`$f`=?", $fields));
            $sql = "UPDATE `$tabel` SET $set WHERE `$pk`=?";
            $values[] = (int)$id;
        } else {
            $names = implode(",", array_map(fn($f)=>"`$f`", $fields));
            $marks = implode(",", array_fill(0, count($fields), "?"));
            $sql = "INSERT INTO `$tabel` ($names) VALUES ($marks)";
        }
        $pdo->prepare($sql)->execute($values);
        header("Location: data.php?tabel=" . urlencode($tabel)); exit;
    } catch (PDOException $e) { $pesan = "Gagal menyimpan. Periksa data dan relasi tabel."; }
}
$edit = null;
if (isset($_GET["edit"])) {
    $st = $pdo->prepare("SELECT * FROM `$tabel` WHERE `$pk`=?");
    $st->execute([(int)$_GET["edit"]]); $edit = $st->fetch();
}
$rows = $pdo->query("SELECT * FROM `$tabel` ORDER BY `$pk` DESC")->fetchAll();
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Data <?= h($tabel) ?></title>
<style>
body{font-family:Arial;background:#f3f5f8;margin:0;padding:22px;color:#202936}
.panel{background:white;padding:18px;border-radius:10px;margin:15px 0;overflow:auto}
input{padding:9px;margin:5px;border:1px solid #ccd2dc;border-radius:5px;max-width:95%}
button{padding:9px 14px;background:#1769aa;color:white;border:0;border-radius:5px}
table{border-collapse:collapse;width:100%;font-size:14px}th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left;white-space:nowrap}
a{color:#1769aa;text-decoration:none}.pesan{color:#b00020}
</style></head><body>
<a href="dashboard.php">← Kembali ke Dashboard</a><h2>Data <?= h(ucfirst($tabel)) ?></h2>
<?php if (!empty($pesan)): ?><p class="pesan"><?= h($pesan) ?></p><?php endif; ?>
<div class="panel"><h3><?= $edit ? "Edit Data" : "Tambah Data" ?></h3>
<form method="post"><input type="hidden" name="id" value="<?= h($edit[$pk] ?? "") ?>">
<?php foreach (array_slice($kolom,1) as $field): ?>
<label><?= h($field) ?><br><input name="<?= h($field) ?>" placeholder="<?= h($field) ?>" value="<?= h($edit[$field] ?? "") ?>" required></label>
<?php endforeach; ?>
<button type="submit">Simpan</button>
<?php if($edit): ?> <a href="data.php?tabel=<?= h($tabel) ?>">Batal</a><?php endif; ?>
</form></div>
<div class="panel"><h3>Daftar <?= h(ucfirst($tabel)) ?></h3><table><thead><tr>
<?php foreach($kolom as $c): ?><th><?= h($c) ?></th><?php endforeach; ?><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><?php foreach($kolom as $c): ?><td><?= h($r[$c]) ?></td><?php endforeach; ?>
<td><a href="data.php?tabel=<?= h($tabel) ?>&edit=<?= h($r[$pk]) ?>">Edit</a> |
<a onclick="return confirm('Hapus data ini?')" href="data.php?tabel=<?= h($tabel) ?>&hapus=<?= h($r[$pk]) ?>">Hapus</a></td></tr><?php endforeach; ?>
</tbody></table></div></body></html>
