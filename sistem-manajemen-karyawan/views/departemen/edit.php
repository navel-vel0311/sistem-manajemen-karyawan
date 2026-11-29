<!DOCTYPE html>
<html>
<head>
    <title>Edit Departemen</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Departemen</h2>
        <form method="post" action="index.php">
            <input type="hidden" name="id_departemen" value="<?= $row['id_departemen']; ?>">
            <table>
                <tr>
                    <td>Nama Departemen</td>
                    <td><input type="text" name="nama_departemen" value="<?= htmlspecialchars($row['nama_departemen']); ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="updateDepartemen" value="Simpan Perubahan">
                        <a href="index.php?menu=departemen">Kembali</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
