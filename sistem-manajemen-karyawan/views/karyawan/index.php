<h2>Data Karyawan</h2>
<p><a href="index.php?tambahKaryawan=1">Tambah Data</a></p>
<table>
    <tr>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Email</th>
        <th>Departemen</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= htmlspecialchars($row['nama']); ?></td>
        <td><?= htmlspecialchars($row['jabatan']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['nama_departemen']); ?></td>
        <td>
            <a href="index.php?editKaryawan=<?= $row['id_karyawan']; ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?hapusKaryawan=<?= $row['id_karyawan']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
