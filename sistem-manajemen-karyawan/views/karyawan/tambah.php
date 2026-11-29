<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Karyawan</h2>
        <form method="post" action="index.php">
            <table>
                <tr>
                    <td>Nama Karyawan</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td><input type="text" name="jabatan" required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" name="email" required></td>
                </tr>
                <tr>
                    <td>Departemen</td>
                    <td>
                        <select name="id_departemen" required>
                            <option value="">-- Pilih Departemen --</option>
                            <?php while ($dept = mysqli_fetch_assoc($departemen)) { ?>
                                <option value="<?= $dept['id_departemen']; ?>">
                                    <?= htmlspecialchars($dept['nama_departemen']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="simpanKaryawan" value="Simpan">
                        <a href="index.php?menu=karyawan">Kembali</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
