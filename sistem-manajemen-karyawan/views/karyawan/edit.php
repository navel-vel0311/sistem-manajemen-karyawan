<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Karyawan</h2>
        <form method="post" action="index.php">
            <input type="hidden" name="id_karyawan" value="<?= $row['id_karyawan']; ?>">
            <table>
                <tr>
                    <td>Nama Karyawan</td>
                    <td><input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required></td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td><input type="text" name="jabatan" value="<?= htmlspecialchars($row['jabatan']); ?>" required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" required></td>
                </tr>
                <tr>
                    <td>Departemen</td>
                    <td>
                        <select name="id_departemen" required>
                            <?php
                            while ($dept = mysqli_fetch_assoc($departemen)) {
                                // pilih departemen yang sedang dipakai
                                $selected = ($dept['id_departemen'] == $row['id_departemen']) ? "selected" : "";
                            ?>
                                <option value="<?= $dept['id_departemen']; ?>" <?= $selected; ?>>
                                    <?= htmlspecialchars($dept['nama_departemen']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="updateKaryawan" value="Simpan Perubahan">
                        <a href="index.php?menu=karyawan">Kembali</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
