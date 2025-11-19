<?= $this->include('templates/header') ?>

<h2>Edit Buku</h2>

<form method="post" action="<?= base_url('books/update/' . $book['id']) ?>">
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" class="form-control" name="judul" value="<?= esc($book['judul']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Pengarang</label>
        <input type="text" class="form-control" name="pengarang" value="<?= esc($book['pengarang']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Penerbit</label>
        <input type="text" class="form-control" name="penerbit" value="<?= esc($book['penerbit']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input type="number" class="form-control" name="tahun_terbit" value="<?= esc($book['tahun_terbit']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Jumlah Halaman</label>
        <input type="number" class="form-control" name="jumlah_halaman" value="<?= esc($book['jumlah_halaman']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select class="form-control" name="kategori" required>
            <?php foreach ($kategori_options as $kategori): ?>
                <option value="<?= $kategori ?>" <?= $book['kategori'] == $kategori ? 'selected' : '' ?>>
                    <?= $kategori ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" class="form-control" name="isbn" value="<?= esc($book['isbn']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select class="form-control" name="status" required>
            <?php foreach ($status_options as $status): ?>
                <option value="<?= $status ?>" <?= $book['status'] == $status ? 'selected' : '' ?>>
                    <?= $status ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('books') ?>" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->include('templates/footer') ?>