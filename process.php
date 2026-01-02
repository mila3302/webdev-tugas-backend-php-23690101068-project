<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (strlen($name) < 3) {
        echo "<p>Nama minimal 3 karakter.</p>";
        echo "<a href='index.php'>Kembali</a>";
        exit;
    }

    if (strlen($message) < 10) {
        echo "<p>Pesan minimal 10 karakter.</p>";
        echo "<a href='index.php'>Kembali</a>";
        exit;
    }

    echo "<h2>Terima kasih, $name!</h2>";
    echo "<p>Pesan Anda:</p>";
    echo "<blockquote>$message</blockquote>";
    echo "<br><a href='index.php'>Kirim pesan lagi</a>";

} else {
    echo "Akses tidak diizinkan.";
}
?>