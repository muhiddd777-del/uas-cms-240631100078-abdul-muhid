<div class="card card-body mx-auto" style="max-width:640px">
<h1 class="h4"><?= $judul ?></h1>
<?= validation_errors('<div class="alert alert-danger py-2">', '</div>') ?>
<?= form_open($aksi, array('novalidate' => 'novalidate')) ?>
  <?php foreach (array('nama_barang' => array('Nama barang', 'text'), 'lokasi' => array('Lokasi', 'text'), 'tanggal' => array('Tanggal', 'date')) as $f => $x): ?>
    <label class="form-label" for="<?= $f ?>"><?= $x[0] ?></label>
    <input class="form-control mb-3" type="<?= $x[1] ?>" id="<?= $f ?>" name="<?= $f ?>" value="<?= set_value($f, $barang ? $barang->$f : '') ?>">
  <?php endforeach ?>
  <label class="form-label" for="deskripsi">Deskripsi</label>
  <textarea class="form-control mb-3" id="deskripsi" name="deskripsi" rows="3"><?= set_value('deskripsi', $barang ? $barang->deskripsi : '') ?></textarea>
  <label class="form-label" for="status">Status</label>
  <select class="form-select mb-3" id="status" name="status">
    <?php foreach ($pilihan as $p): ?>
      <option <?= set_select('status', $p, $barang && $barang->status === $p) ?>><?= $p ?></option>
    <?php endforeach ?>
  </select>
  <button class="btn btn-success">Simpan</button>
  <a class="btn btn-link" href="<?= site_url('barang/daftar') ?>">Batal</a>
<?= form_close() ?>
</div>
