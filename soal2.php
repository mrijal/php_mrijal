<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "
    SELECT hobi.hobi AS hobi, COUNT(DISTINCT hobi.person_id) AS jumlah
    FROM hobi
";

if (!empty($search)) {
    $sql .= " WHERE hobi.hobi LIKE '%$search%'";
}

$sql .= " GROUP BY hobi.hobi ORDER BY jumlah DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>SOAL 2 | mrijal</title>
    <style>
        table { border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ccc; }
    </style>
</head>
<body>

<h2>Data Hobi</h2>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Cari hobi..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Cari</button>
</form>

<br>

<table>
    <thead>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['hobi'] ? htmlspecialchars($row['hobi']) : '-' ?></td>
                <td><?= $row['jumlah'] ? htmlspecialchars($row['jumlah']) : '-' ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align: center;">Data tidak ditemukan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>