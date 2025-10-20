<?php require_once 'header.php'; require_once __DIR__.'/../config/db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $barang_id = $_POST['barang_id']; $qty = (int)$_POST['qty'];
    // check stock
    $cur = $pdo->prepare('SELECT stok FROM barang WHERE id=?'); $cur->execute([$barang_id]); $row = $cur->fetch();
    if(!$row || $row['stok'] < $qty){
        $err = 'Stok tidak cukup';
    }else{
        $pdo->prepare('INSERT INTO barang_keluar (barang_id,qty,created_at) VALUES (?,?,NOW())')->execute([$barang_id,$qty]);
        $pdo->prepare('UPDATE barang SET stok=stok-? WHERE id=?')->execute([$qty,$barang_id]);
        header('Location: barang_keluar.php'); exit;
    }
}
$keluar = $pdo->query('SELECT bk.*, b.nama FROM barang_keluar bk JOIN barang b ON b.id=bk.barang_id ORDER BY bk.id ASC')->fetchAll();
$barang = $pdo->query('SELECT * FROM barang')->fetchAll();
?>
<h2>Barang Keluar</h2>
<?php if(isset($err)): ?><div class='alert alert-danger'><?=htmlspecialchars($err)?></div><?php endif; ?>
<form method='post'>
  <div class='row'>
    <div class='col-md-6'><select name='barang_id' class='form-select' required><?php foreach($barang as $b): ?><option value='<?=$b['id']?>'><?=$b['nama']?> (stok <?=$b['stok']?>)</option><?php endforeach;?></select></div>
    <div class='col-md-3'><input name='qty' type='number' class='form-control' value='1' required></div>
    <div class='col-md-3'><button class='btn btn-danger'>Proses Keluar</button></div>
  </div>
</form>
<table class='table mt-3'><tr><th>ID</th><th>Barang</th><th>Qty</th><th>Tanggal</th></tr>
<?php foreach($keluar as $m): ?>
<tr><td><?=$m['id']?></td><td><?=htmlspecialchars($m['nama'])?></td><td><?=$m['qty']?></td><td><?=$m['created_at']?></td></tr>
<?php endforeach; ?></table>
<?php require_once 'footer.php'; ?>
