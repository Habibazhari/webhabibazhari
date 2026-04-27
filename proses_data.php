<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['v_nama'];
    $user = $_POST['v_user'];
    $pass = $_POST['v_pass'];

    $host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "pengguna_php";

    $kon = mysqli_connect($host, $db_user, $db_pass, $db_name);

    // Cek koneksi
    if (!$kon) {
        die("Koneksi Error: " . mysqli_connect_error());
    }

    $query = "INSERT INTO user_php (nama_user, username, password) 
              VALUES ('$nama', '$user', '$pass')";

    if (mysqli_query($kon, $query)) {
        echo "<h3>Data Berhasil Disimpan!</h3>";
        echo "<a href='halaman_input.php'>Kembali</a>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($kon);
    }

    mysqli_close($kon);
}
?>