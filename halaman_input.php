<!DOCTYPE html>
<html>
<head>
    <title>Input Data User</title>
</head>
<body>
    <h2>Form Registrasi</h2>
    <form action="proses_data.php" method="POST">
        <div>
            Nama: <br>
            <input type="text" name="v_nama" required>
        </div><br>
        
        <div>
            Username: <br>
            <input type="text" name="v_user" required>
        </div><br>
        
        <div>
            Password: <br>
            <input type="password" name="v_pass" required>
        </div><br>

        <button type="submit" name="simpan">Simpan Data</button>
    </form>
</body>
</html>