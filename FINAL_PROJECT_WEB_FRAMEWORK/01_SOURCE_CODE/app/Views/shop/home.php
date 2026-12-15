<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="dash-split">
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h1 style="margin:0;font-size:1.65rem;color:var(--ink);">Selamat datang di RasaKita!</h1>
        <p style="margin:2px 0 0;color:var(--muted);font-size:.9rem;"><?= date('d F Y, l') ?> | Kuliner Nusantara Pilihan</p>
      </div>
      <a href="<?= site_url('katalog') ?>" class="btn btn-roast btn-sm">Lihat Semua Menu</a>
    </div>

    <div class="coral-banner">
      <div>
        <strong style="font-size:1.25rem;display:block;margin-bottom:4px;">Menu Favorit Hari Ini</strong>
        <span style="font-size:.9rem;opacity:.96;">
          Pesan menu favorit Anda dengan pilihan tingkat pedas dan porsi. Gratis ongkir untuk belanja minimal Rp 200.000.
        </span>
      </div>
      <a href="<?= site_url('katalog') ?>" class="btn btn-sm" style="background:#FFFFFF;color:var(--plum);white-space:nowrap;">Pesan Sekarang</a>
    </div>

    <div class="square-kpis">
      <div class="square-kpi">
        <strong><?= (int) $totalProduk ?></strong>
        <span>Varian Tersedia</span>
      </div>
      <div class="square-kpi">
        <strong><?= (int) $totalFavorit ?></strong>
        <span>Disimpan Favorit</span>
      </div>
      <div class="square-kpi">
        <strong><?= (int) $totalPesanan ?></strong>
        <span>Pesanan Tercatat</span>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h2 style="margin:0;font-size:1.15rem;color:var(--ink);">Menu Pilihan Hari Ini</h2>
      <a href="<?= site_url('katalog') ?>" style="font-size:.86rem;font-weight:700;color:var(--coral);">Lihat semua</a>
    </div>

    <div class="product-grid-2">
      <?php foreach ($unggulan as $p): ?>
        <article class="product-card">
          <?php if (! empty($p['foto'])): ?>
            <img src="<?= base_url('uploads/produk/' . $p['foto']) ?>" alt="<?= esc($p['nama']) ?>" class="product-media" width="480" height="360">
          <?php endif; ?>
          <div class="product-body">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
              <span class="tag"><?= esc($p['level_pedas']) ?></span>
              <span class="mono" style="font-size:.76rem;color:var(--muted);"><?= esc($p['jenis_sajian']) ?></span>
            </div>
            <h3><?= esc($p['nama']) ?></h3>
            <p><?= esc($p['bahan_utama']) ?></p>
            <div class="product-foot">
              <span class="price">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></span>
              <div style="display:flex;gap:6px;">
                <?php if (session()->get('role') === 'pembeli'): ?>
                  <form action="<?= site_url('favorit/toggle/' . $p['id']) ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm" aria-label="Simpan favorit">
                      <?= in_array((int) $p['id'], $favIds, true) ? 'Tersimpan' : 'Favorit' ?>
                    </button>
                  </form>
                <?php endif; ?>
                <a href="<?= site_url('produk/' . $p['slug']) ?>" class="btn btn-roast btn-sm">Detail</a>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

  <aside class="amber-panel">
    <h2 style="margin:0 0 6px;font-size:1.25rem;color:var(--ink);">Pilih Sesuai Selera</h2>
    <p style="margin:0 0 14px;font-size:.84rem;">Cari menu dengan tingkat pedas yang paling pas untuk Anda.</p>

    <a href="<?= site_url('katalog?level=Tidak Pedas') ?>" class="brew-pill">
      <span>Tidak Pedas</span>
      <span class="mono" style="color:var(--plum);">Pilih</span>
    </a>
    <a href="<?= site_url('katalog?level=Ringan') ?>" class="brew-pill">
      <span>Pedas Ringan</span>
      <span class="mono" style="color:var(--plum);">Pilih</span>
    </a>
    <a href="<?= site_url('katalog?level=Sedang') ?>" class="brew-pill">
      <span>Pedas Sedang</span>
      <span class="mono" style="color:var(--plum);">Pilih</span>
    </a>
    <a href="<?= site_url('katalog?level=Pedas') ?>" class="brew-pill">
      <span>Pedas Mantap</span>
      <span class="mono" style="color:var(--plum);">Pilih</span>
    </a>

    <h3 style="margin:22px 0 10px;font-size:1rem;color:var(--ink);">Ulasan Pembeli Terbaru</h3>
    <?php if ($ulasanTerbaru === []): ?>
      <div class="progress-card" style="font-size:.84rem;color:var(--muted);">Belum ada ulasan pembeli.</div>
    <?php else: ?>
      <?php foreach ($ulasanTerbaru as $rev): ?>
        <div class="progress-card">
          <div style="display:flex;justify-content:space-between;font-size:.82rem;">
            <strong><?= esc($rev['nama_user']) ?></strong>
            <span class="mono" style="font-weight:700;color:var(--coral);"><?= (int) $rev['rating'] ?>/5</span>
          </div>
          <a href="<?= site_url('produk/' . $rev['slug']) ?>" style="font-size:.78rem;font-weight:700;display:block;margin:2px 0 4px;"><?= esc($rev['nama_produk']) ?></a>
          <p style="margin:0;font-size:.82rem;color:var(--muted);"><?= esc($rev['komentar']) ?></p>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </aside>
</div>

<?= $this->endSection() ?>
