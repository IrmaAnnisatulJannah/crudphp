<?php
include 'db.php';

// Pastikan ID ada di URL
if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan!");
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data produk tidak ditemukan di database.");
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $price = $_POST['price'];
    $image = $data['image']; // default: pakai gambar lama

    // Jika user upload gambar baru
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // Hapus gambar lama jika ada
                if (!empty($data['image']) && file_exists("uploads/" . $data['image'])) {
                    unlink("uploads/" . $data['image']);
                }
                $image = $fileName; // Simpan nama file baru (bukan path lengkap)
            } else {
                echo "<p style='color:red;'>Gagal upload gambar baru.</p>";
            }
        } else {
            echo "<p style='color:red;'>Format file tidak didukung (gunakan JPG, PNG, atau GIF).</p>";
        }
    }

    // Update ke database
    $sql = "UPDATE products SET name='$nama', price='$price', image='$image' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<p style='color:red;'>Gagal memperbarui data: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Produk</title>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 400px;
        margin: 50px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #333;
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
        color: #333;
    }

    input[type="text"], input[type="number"], input[type="file"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button, a {
        display: inline-block;
        background-color: #ff92d7ff;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 15px;
        text-decoration: none;
    }

    button:hover, a:hover {
        background-color: #ff92d7ff;
    }

    a {
        background-color: #888;
        margin-left: 10px;
    }

    a:hover {
        background-color: #666;
    }

    .image-preview {
        text-align: center;
        margin-top: 15px;
    }

    .image-preview img {
        width: 120px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
</style>
</head>

<body>
<div class="container">
    <h2>Edit Produk</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['name']) ?>" required>

        <label>Harga:</label>
        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($data['price']) ?>">

        <label>Gambar Lama:</label>
        <div class="image-preview">
            <?php if (!empty($data['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($data['image']) ?>" alt="Gambar Produk">
            <?php else: ?>
                <p>(tidak ada gambar)</p>
            <?php endif; ?>
        </div>

        <label>Ganti Gambar :</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif">

        <div style="text-align:center;">
            <button type="submit">Update</button>
            <a href="index.php">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
