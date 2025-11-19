<?= $this->include('templates/header') ?>

<h2>Daftar Buku</h2>
<a href="<?= base_url('books/create') ?>" class="btn btn-primary mb-3">Tambah Buku Baru</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?= esc($book['judul']) ?></td>
                <td><?= esc($book['pengarang']) ?></td>
                <td><?= esc($book['penerbit']) ?></td>
                <td><?= esc($book['tahun_terbit']) ?></td>
                <td><?= esc($book['kategori']) ?></td>
                <td>
                    <span class="badge bg-<?= $book['status'] == 'Tersedia' ? 'success' : 'warning' ?>">
                        <?= esc($book['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="<?= base_url('books/edit/' . $book['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('books/delete/' . $book['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data buku</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
