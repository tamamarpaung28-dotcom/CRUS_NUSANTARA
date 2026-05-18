<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body { background-color: #0f0f11; color: #eaeaea; font-family: sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #2a2a2e; padding-bottom: 20px; margin-bottom: 30px; }
        h2 { margin: 0; font-weight: 400; }
        .btn { padding: 8px 16px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-add { background: #d4af37; color: #0f0f11; font-weight: bold; }
        .btn-logout { border: 1px solid #ff6b6b; color: #ff6b6b; }
        .btn-edit { border: 1px solid #d4af37; color: #d4af37; margin-right: 8px; }
        .btn-delete { border: 1px solid #ff6b6b; color: #ff6b6b; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1d; border: 1px solid #2a2a2e; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #2a2a2e; }
        th { background: #222226; color: #d4af37; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-admin">
            <h2>Sistem Manajemen <span>Inventaris</span></h2>
            <div>
                <a href="tambah.php" class="btn btn-add">+= Tambah Mobil</a>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Skala</th>
                    <th>Lini Produk</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM products";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['productCode'] . "</td>";
                        echo "<td>" . $row['productName'] . "</td>";
                        echo "<td>" . $row['productScale'] . "</td>";
                        echo "<td>" . $row['productLine'] . "</td>";
                        echo "<td>" . $row['quantityInStock'] . "</td>";
                        echo "<td>$" . number_format($row['buyPrice'], 2) . "</td>";
                        echo "<td>
                                <a href='edit.php?id=" . $row['productCode'] . "' class='btn btn-edit'>Edit</a>
                                <a href='hapus.php?id=" . $row['productCode'] . "' class='btn btn-delete' onclick='return confirm(\"Hapus produk ini?\")'>Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
    echo "<tr><td colspan='7' style='text-align:center; color:#888;'>Tidak ada data produk.</td></tr>";
}
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>