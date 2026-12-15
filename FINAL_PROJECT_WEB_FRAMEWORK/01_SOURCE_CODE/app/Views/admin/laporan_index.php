<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 class="display" style="font-size:1.7rem;">Laporan Transaksi</h1>
    <p>Analisis pesanan berdasarkan periode dan status transaksi.</p>
  </div>
</div>

<form method="get" action="<?= site_url('admin/laporan') ?>" class="card" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:end;">
  <div class="field" style="margin:0;">
    <label for="from">Dari Tanggal</label>
    <input type="date" id="from" name="from" value="<?= esc($from) ?>">
  </div>
  <div class="field" style="margin:0;">
    <label for="to">Sampai Tanggal</label>
    <input type="date" id="to" name="to" value="<?= esc($to) ?>">
  </div>
  <div class="field" style="margin:0;">
    <label for="status">Status</label>
    <select id="status" name="status">
      <option value="">Semua Status</option>
      <?php foreach (['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $option): ?>
        <option value="<?= esc($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= esc(ucwords(str_replace('_', ' ', $option))) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-crema">Terapkan Filter</button>
</form>

<div class="square-kpis" style="margin-top:18px;">
  <div class="square-kpi"><strong><?= (int) $total ?></strong><span>Total Pesanan</span></div>
  <div class="square-kpi"><strong><?= (int) $selesai ?></strong><span>Pesanan Selesai</span></div>
  <div class="square-kpi"><strong>Rp <?= number_format((int) $omzet, 0, ',', '.') ?></strong><span>Omzet Selesai</span></div>
</div>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>Tanggal</th><th>Invoice</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
        <?php if ($orders === []): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);">Tidak ada transaksi pada filter ini.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= esc(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
              <td class="mono"><?= esc($order['invoice']) ?></td>
              <td><?= esc($order['nama_penerima']) ?></td>
              <td>Rp <?= number_format((int) $order['total'], 0, ',', '.') ?></td>
              <td><span class="tag tag-<?= esc($order['status']) ?>"><?= esc(ucwords(str_replace('_', ' ', $order['status']))) ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
