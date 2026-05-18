<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusantara Classic Auto</title>
    <style>
        :root {
            --bg-color: #0f0f11;
            --surface-color: #1a1a1d;
            --text-main: #eaeaea;
            --text-muted: #888;
            --accent: #d4af37; /* Warna emas klasik */
            --border-color: #2a2a2e;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        header {
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--surface-color);
            position: relative;
        }

        .btn-login {
            position: absolute;
            top: 20px;
            right: 20px;
            background: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: var(--accent);
            color: var(--bg-color);
        }

        h1 {
            margin: 0;
            font-weight: 300;
            letter-spacing: 2px;
            font-size: 28px;
            text-transform: uppercase;
        }

        h1 span {
            color: var(--accent);
            font-weight: 600;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 24px;
            border-left: 3px solid var(--accent);
            padding-left: 12px;
        }

        /* Grid untuk Produk */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .product-card {
            background-color: var(--surface-color);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 24px;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover; /* Memastikan gambar proporsional dan tidak gepeng */
            border-radius: 4px;
            margin-bottom: 16px;
            background-color: #222226; /* Warna latar belakang cadangan */
        }

        .product-code {
            font-size: 12px;
            color: var(--text-muted);
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }

        .product-name {
            font-size: 18px;
            margin: 0 0 16px 0;
            font-weight: 500;
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .badge {
            background-color: #2c2c30;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .price {
            font-size: 20px;
            color: var(--accent);
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
            font-size: 14px;
            border-top: 1px solid var(--border-color);
            margin-top: 60px;
        }
    </style>
</head>
<body>

    <header>
        <a href="login.php" class="btn-login">Login Admin</a>
        <h1>Nusantara <span>Classic</span> Auto</h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">Premium Scale Models Collection</p>
    </header>

    <div class="container">
        <h2 class="section-title">Katalog Inventaris</h2>

        <div class="product-grid">
            <?php
            // Query untuk mengambil data termasuk kolom gambar yang baru ditambahkan
            $sql = "SELECT productCode, productName, productScale, quantityInStock, buyPrice, image FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='product-card'>";
                    
                    // Logika pengecekan file gambar
                    $gambar = !empty($row["image"]) ? "images/" . $row["image"] : "https://via.placeholder.com/300x200/222226/888888?text=No+Image";
                    echo "<img src='$gambar' alt='" . $row["productName"] . "' class='product-image'>";

                    echo "<span class='product-code'>ID: " . $row["productCode"] . "</span>";
                    echo "<h3 class='product-name'>" . $row["productName"] . "</h3>";
                    
                    echo "<div class='product-details'>";
                    echo "<span class='badge'>Scale " . $row["productScale"] . "</span>";
                    echo "<span style='color: var(--text-muted);'>Stok: " . $row["quantityInStock"] . " unit</span>";
                    echo "</div>";

                    echo "<div class='price'>$" . number_format($row["buyPrice"], 2) . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: var(--text-muted);'>Belum ada data produk di database.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <footer>
        &copy; 2026 PT Nusantara Classic Auto Indonesia.<br>
        Sistem Manajemen Inventaris Internal.
    </footer>

</body>
</html>