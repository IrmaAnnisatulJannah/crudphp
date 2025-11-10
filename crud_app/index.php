<?php
include 'db.php';

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total records
$countSql = "SELECT COUNT(*) AS total FROM products WHERE name LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

// Fetch records
$sql = "SELECT * FROM products WHERE name LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product List</title>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 85%;
        margin: 30px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(161, 73, 104, 0.1);
    }

    h2 {
        text-align: center;
        color: #ff92d7ff;
    }

    form {
        text-align: center;
        margin-bottom: 20px;
    }

    input[type='text'] {
        padding: 8px;
        width: 250px;
        border-radius: 5px;
        border: 1px solid #b12952ff;
    }

    button {
        background-color: #ff92d7ff;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    button:hover {
        background-color: #ff92d7ff;
    }

    a {
        text-decoration: none;
        color: white;
        padding: 7px 12px;
        border-radius: 5px;
        background-color: #ff92d7ff;
        margin: 2px;
        font-size: 14px;
    }

    a:hover {
        background-color: #ff92d7ff;
    }

    .btn-delete {
        background-color: #ffd2e5ff;
    }

    .btn-delete:hover {
        background-color: #ffd2e5ff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td {
        border: 1px solid #ddddddff;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #ff92d7ff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #e6f7e6;
    }

    img {
        border-radius: 5px;
    }

    .pagination {
        text-align: center;
        margin-top: 20px;
    }

    .pagination a {
        background: #ddd;
        color: #8a3e6aff;
        padding: 6px 10px;
        border-radius: 4px;
        margin: 3px;
    }

    .pagination a:hover {
        background: #a05182ff;
        color: #fff;
    }

    .add-btn {
        display: inline-block;
        margin-bottom: 10px;
        background-color: #7d4165ff;
    }

    .add-btn:hover {
        background-color: #7d4165ff;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Daftar Produk</h2>

    <form method='GET'>
        <input type='text' name='search' placeholder='Search by name...' value='<?php echo htmlspecialchars($search); ?>'>
        <button type='submit'>Search</button>
    </form>

    <a href='add.php' class='add-btn'>+ Add New Product</a>

    <table>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Price</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php 
        $no = $start + 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { 
                echo "<tr>
                        <td>$no</td>
                        <td>{$row['name']}</td>
                        <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
                        <td><img src='uploads/{$row['image']}' width='80'></td>
                        <td>
                            <a href='edit.php?id={$row['id']}'>Edit</a>
                            <a href='delete.php?id={$row['id']}' class='btn-delete' onclick=\"return confirm('Yakin hapus data ini?');\">Delete</a>
                        </td>
                     </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='5'>Tidak ada produk ditemukan.</td></tr>";
        }
        ?>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <a href='?page=<?php echo $i; ?>&search=<?php echo $search; ?>'><?php echo $i; ?></a>
        <?php } ?>
    </div>
</div>

</body>
</html>
