<?php if ($this->session->flashdata('pesan')): ?>
  <div class="alert alert-success"><?= html_escape($this->session->flashdata('pesan')) ?></div>
<?php endif ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Daftar barang</h1>
  <a class="btn btn-success" href="<?= site_url('barang/tambah') ?>">Tambah data</a>
</div>
<form method="get" action="<?= site_url('barang/daftar') ?>" class="row g-2 mb-3">
  <div class="col-md-6"><input class="form-control" name="cari" placeholder="Cari nama atau lokasi" value="<?= html_escape($cari) ?>"></div>
  <div class="col-8 col-md-4"><select class="form-select" name="status">
    <option value="">Semua status</option>
    <?php foreach ($pilihan as $p): ?><option <?= $status === $p ? 'selected' : '' ?>><?= $p ?></option><?php endforeach ?>
  </select></div>
  <div class="col-4 col-md-2"><button class="btn btn-secondary w-100">Cari</button></div>
</form>
<div class="table-responsive bg-white rounded">
<table class="table align-middle mb-0">
  <thead><tr><th>No</th><th>Nama barang</th><th>Lokasi</th><th>Tanggal</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $warna = array('Hilang' => 'danger', 'Ditemukan' => 'primary', 'Dikembalikan' => 'success'); ?>
  <?php foreach ($barang as $i => $b): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= html_escape($b->nama_barang) ?></td>
      <td><?= html_escape($b->lokasi) ?></td>
      <td class="text-nowrap"><?= date('d-m-Y', strtotime($b->tanggal)) ?></td>
      <td><?= html_escape($b->deskripsi) ?></td>
      <td><span class="badge text-bg-<?= $warna[$b->status] ?>"><?= $b->status ?></span></td>
      <td class="text-nowrap">
        <a class="btn btn-warning btn-sm" href="<?= site_url('barang/edit/'.$b->id) ?>">Ubah</a>
        <?= form_open('barang/hapus/'.$b->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus data ini?')")) ?>
          <button class="btn btn-danger btn-sm">Hapus</button>
        <?= form_close() ?>
      </td>
    </tr>
  <?php endforeach ?>
  <?php if ( ! $barang): ?><tr><td colspan="7" class="text-center py-4">Belum ada data yang cocok.</td></tr><?php endif ?>
  </tbody>
</table>
</div>
