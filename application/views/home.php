<div class="hero p-4 p-md-5 mb-4">
  <h1>TemuBarang Kampus</h1>
  <p class="lead">Catat barang yang hilang atau ditemukan agar cepat kembali ke pemiliknya.</p>
  <a class="btn btn-warning me-2 mb-2" href="<?= site_url('barang/tambah') ?>">Tambah data</a>
  <a class="btn btn-light mb-2" href="<?= site_url('barang/daftar') ?>">Lihat daftar</a>
</div>
<div class="row g-3">
<?php foreach ($jumlah as $nama => $n): ?>
  <div class="col-md-4"><a class="card card-body text-decoration-none" href="<?= site_url('barang/daftar?status='.$nama) ?>">
    <span class="display-6"><?= $n ?></span><?= $nama ?>
  </a></div>
<?php endforeach ?>
</div>
