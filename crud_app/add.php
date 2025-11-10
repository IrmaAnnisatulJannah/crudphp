<?php
include 'db.php';

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);

    // Validasi input
    if (empty($name) || empty($price)) {
        echo "Nama dan harga tidak boleh kosong!";
    } elseif (!is_numeric($price)) {
        echo "Harga harus berupa angka!";
    } else {
        // Upload file gambar
        $image = $_FILES['image']['name'];
        $target = 'uploads/' . basename($image);

        // Pastikan folder uploads ada
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Gunakan prepared statement agar aman dari SQL Injection
            $sql = "INSERT INTO products (name, price, image) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $name, $price, $image);

            if (mysqli_stmt_execute($stmt)) {
                header('Location: index.php');
                exit();
            } else {
                echo "Gagal menyimpan data ke database: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "Upload gambar gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        form { background: #fff; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        input[type="text"], input[type="number"], input[type="file"] {
            width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            background: #ff92d7ff; color: white; padding: 10px 15px;
            border: none; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #ff92d7ff; }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Tambah Produk Baru</h2>
    <form action="add.php" method="POST" enctype="multipart/form-data">
        <label>Nama Produk:</label>
        <input type="text" name="name" required>

        <label>Harga:</label>
        <input type="number" name="price" required>

        <label>Gambar:</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" name="submit">Tambah Produk</button>
    </form>
</body>
</html>