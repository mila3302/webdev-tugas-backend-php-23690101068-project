<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pesan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Form Kirim Pesan</h2>

<form action="process.php" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Pesan:</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <button type="submit">Kirim</button>
</form>

</body>
</html>
