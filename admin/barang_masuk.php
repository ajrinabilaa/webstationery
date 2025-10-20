<?php require_once 'header.php'; require_once __DIR__.'/../config/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $barang_id = $_POST['barang_id']; $qty = (int)$_POST['qty'];
    $pdo->prepare('INSERT INTO barang_masuk (barang_id,qty,created_at) VALUES (?,?,NOW())')->execute([$barang_id,$qty]);
    $pdo->prepare('UPDATE barang SET stok=stok+? WHERE id=?')->execute([$qty,$barang_id]);
    header('Location: barang_masuk.php'); exit;
}
$masuk = $pdo->query('SELECT bm.*, b.nama FROM barang_masuk bm JOIN barang b ON b.id=bm.barang_id ORDER BY bm.id ASC')->fetchAll();
$barang = $pdo->query('SELECT * FROM barang')->fetchAll();
?>
<h2>Barang Masuk</h2>
<form method='post'>
  <div class='row'>
    <div class='col-md-6'><select name='barang_id' class='form-select' required><?php foreach($barang as $b): ?><option value='<?=$b['id']?>'><?=$b['nama']?></option><?php endforeach;?></select></div>
    <div class='col-md-3'><input name='qty' type='number' class='form-control' value='1' required></div>
    <div class='col-md-3'><button class='btn btn-success'>Tambah</button></div>
  </div>
</form>
<table class='table mt-3'><tr><th>ID</th><th>Barang</th><th>Qty</th><th>Tanggal</th></tr>
<?php foreach($masuk as $m): ?>
<tr><td><?=$m['id']?></td><td><?=htmlspecialchars($m['nama'])?></td><td><?=$m['qty']?></td><td><?=$m['created_at']?></td></tr>
<?php endforeach; ?></table>
<?php require_once 'footer.php'; ?>
