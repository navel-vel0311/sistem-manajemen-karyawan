<!DOCTYPE html>
<html>
<head>
    <title>Tambah Departemen</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Departemen</h2>
        <form method="post" action="index.php">
            <table>
                <tr>
                    <td>Nama Departemen</td>
                    <td><input type="text" name="nama_departemen" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="simpanDepartemen" value="Simpan">
                        <a href="index.php?menu=departemen">Kembali</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
