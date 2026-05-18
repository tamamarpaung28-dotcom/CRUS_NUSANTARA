<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE productCode='$id'");
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $productName = $_POST['productName'];
    $productScale = $_POST['productScale'];
    $productLine = $_POST['productLine'];
    $quantityInStock = $_POST['quantityInStock'];
    $buyPrice = $_POST['buyPrice'];

    $sql = "UPDATE products SET 
            productName='$productName', 
            productScale='$productScale', 
            productLine='$productLine', 
            quantityInStock='$quantityInStock', 
            buyPrice='$buyPrice' 
            WHERE productCode='$id'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        body { background-color: #0f0f11; color: #eaeaea; font-family: sans-serif; padding: 40px; }
        .form-box { max-width: 500px; margin: 0 auto; background: #1a1a1d; padding: 30px; border-radius: 8px; border: 1px solid #2a2a2e; }
        h3 { margin-top: 0; font-weight: 400; color: #d4af37; }
        label { display: block; margin-bottom: 8px; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 20px; background: #0f0f11; border: 1px solid #2a2a2e; color: #eaeaea; border-radius: 4px; box-sizing: border-box; }
        .btn-group { display: flex; justify-content: space-between; }
        .btn-submit { background: #d4af37; color: #0f0f11; border: none; font-weight: bold; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        .btn-cancel { color: #888; text-decoration: none; padding: 10px 0; }
    </style>
</head>
<body>
    <div class="form-box">
        <h3>Edit Data Produk: <?php echo $id; ?></h3>
        <form action="" method="POST">
            <label>Nama Produk</label>
            <input type="text" name="productName" value="<?php echo $data['productName']; ?>" required>

            <label>Skala</label>
            <input type="text" name="productScale" value="<?php echo $data['productScale']; ?>" required>

            <label>Lini Produk</label>
            <select name="productLine">
                <?php
                $lines = $conn->query("SELECT productLine FROM productlines");
                while($l = $lines->fetch_assoc()) {
                    $selected = ($l['productLine'] == $data['productLine']) ? "selected" : "";
                    echo "<option value='".$l['productLine']."' $selected>".$l['productLine']."</option>";
                }
                ?>
            </select>

            <label>Jumlah Stok</label>
            <input type="number" name="quantityInStock" value="<?php echo $data['quantityInStock']; ?>" required>

            <label>Harga Beli ($)</label>
            <input type="text" name="buyPrice" value="<?php echo $data['buyPrice']; ?>" required>

            <div class="btn-group">
                <a href="admin.php" class="btn-cancel">Batal</a>
                <button type="submit" name="update" class="btn-submit">Perbarui Data</button>
            </div>
        </form>
    </div>
</body>
</html>