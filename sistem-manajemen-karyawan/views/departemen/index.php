<h2>Data Departemen</h2>
<?php if (!empty($_GET['pesan'])) { ?>
    <p class="pesan"><?= htmlspecialchars($_GET['pesan']); ?></p>
<?php } ?>
<p><a href="index.php?tambahDepartemen=1">Tambah Data</a></p>
<table>
    <tr>
        <th>ID</th>
        <th>Nama Departemen</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id_departemen']; ?></td>
        <td><?= htmlspecialchars($row['nama_departemen']); ?></td>
        <td>
            <a href="index.php?editDepartemen=<?= $row['id_departemen']; ?>">Edit</a> |
            <a onclick="return confirm('Hapus data?')" href="index.php?hapusDepartemen=<?= $row['id_departemen']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
