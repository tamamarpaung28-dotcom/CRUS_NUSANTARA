<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $productCode = $_POST['productCode'];
    $productName = $_POST['productName'];
    $productScale = $_POST['productScale'];
    $productLine = $_POST['productLine'];
    $quantityInStock = $_POST['quantityInStock'];
    $buyPrice = $_POST['buyPrice'];

    // --- LOGIKA UPLOAD GAMBAR ---
    $nama_file = ""; // Default kosong
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        // Buat nama file unik agar tidak bentrok (contoh: S10_1949.jpg)
        $nama_file = $productCode . "." . $ext; 
        $tmp_name = $_FILES['image']['tmp_name'];
        $folder_tujuan = "images/" . $nama_file;
        
        // Pindahkan file dari penyimpanan sementara ke folder images/
        move_uploaded_file($tmp_name, $folder_tujuan);
    }
    // -----------------------------

    // Query INSERT diperbarui untuk memasukkan nama file gambar
    $sql = "INSERT INTO products (productCode, productName, productScale, productLine, quantityInStock, buyPrice, image) 
            VALUES ('$productCode', '$productName', '$productScale', '$productLine', '$quantityInStock', '$buyPrice', '$nama_file')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    } else {
        $error = "Gagal menambah data: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { background-color: #0f0f11; color: #eaeaea; font-family: sans-serif; padding: 40px; }
        .form-box { max-width: 500px; margin: 0 auto; background: #1a1a1d; padding: 30px; border-radius: 8px; border: 1px solid #2a2a2e; }
        h3 { margin-top: 0; font-weight: 400; color: #d4af37; }
        label { display: block; margin-bottom: 8px; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 20px; background: #0f0f11; border: 1px solid #2a2a2e; color: #eaeaea; border-radius: 4px; box-sizing: border-box; }
        .btn-group { display: flex; justify-content: space-between; }
        .btn-submit { background: #d4af37; color: #0f0f11; border: none; font-weight: bold; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        .btn-cancel { color: #888; text-decoration: none; padding: 10px 0; }
        input[type="file"] { background: transparent; padding: 0; border: none; }
    </style>
</head>
<body>
    <div class="form-box">
        <h3>Tambah Replika Mobil Baru</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            
            <label>Gambar Produk</label>
            <input type="file" name="image" accept="image/*">

            <label>Kode Produk</label>
            <input type="text" name="productCode" required placeholder="Contoh: S10_3000">

            <label>Nama Produk</label>
            <input type="text" name="productName" required>

            <label>Skala</label>
            <input type="text" name="productScale" required placeholder="Contoh: 1:18">

            <label>Lini Produk</label>
            <select name="productLine">
                <?php
                $lines = $conn->query("SELECT productLine FROM productlines");
                while($l = $lines->fetch_assoc()) {
                    echo "<option value='".$l['productLine']."'>".$l['productLine']."</option>";
                }
                ?>
            </select>

            <label>Jumlah Stok</label>
            <input type="number" name="quantityInStock" required>

            <label>Harga Beli ($)</label>
            <input type="text" name="buyPrice" required>

            <div class="btn-group">
                <a href="admin.php" class="btn-cancel">Batal</a>
                <button type="submit" name="submit" class="btn-submit">Simpan Produk</button>
            </div>
        </form>
    </div>
</body>
</html>