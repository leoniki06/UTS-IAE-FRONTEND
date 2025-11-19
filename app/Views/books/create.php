<?= $this->include('templates/header') ?>

<h2>Tambah Buku Baru</h2>

<form method="post" action="<?= base_url('books/store') ?>">
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" class="form-control" name="judul" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Pengarang</label>
        <input type="text" class="form-control" name="pengarang" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Penerbit</label>
        <input type="text" class="form-control" name="penerbit" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>
        <input type="number" class="form-control" name="tahun_terbit" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Jumlah Halaman</label>
        <input type="number" class="form-control" name="jumlah_halaman" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select class="form-control" name="kategori" required>
            <option value="">Pilih Kategori</option>
            <?php foreach ($kategori_options as $kategori): ?>
                <option value="<?= $kategori ?>"><?= $kategori ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" class="form-control" name="isbn" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= base_url('books') ?>" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->include('templates/footer') ?>