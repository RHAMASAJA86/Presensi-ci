<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<form class="row g-3 mb-2">
  <div class="col-auto">
    <select name="filter_bulan" class="form-control" required>
        <option value="">Pilih Bulan</option>
        <option value="01" <?= $bulan == '01' ? 'selected' : '' ?>>Januari</option>
        <option value="02" <?= $bulan == '02' ? 'selected' : '' ?>>Februari</option>
        <option value="03" <?= $bulan == '03' ? 'selected' : '' ?>>Maret</option>
        <option value="04" <?= $bulan == '04' ? 'selected' : '' ?>>April</option>
        <option value="05" <?= $bulan == '05' ? 'selected' : '' ?>>Mei</option>
        <option value="06" <?= $bulan == '06' ? 'selected' : '' ?>>Juni</option>
        <option value="07" <?= $bulan == '07' ? 'selected' : '' ?>>Juli</option>
        <option value="08" <?= $bulan == '08' ? 'selected' : '' ?>>Agustus</option>
        <option value="09" <?= $bulan == '09' ? 'selected' : '' ?>>September</option>
        <option value="10" <?= $bulan == '10' ? 'selected' : '' ?>>Oktober</option>
        <option value="11" <?= $bulan == '11' ? 'selected' : '' ?>>November</option>
        <option value="12" <?= $bulan == '12' ? 'selected' : '' ?>>Desember</option>
    </select>

  </div>
  
  <div class="col-auto">
    <select name="filter_tahun" class="form-control" required>
        <?php for ($t = 2023; $t <= date('Y'); $t++) : ?>
            <option value="<?= $t ?>" <?= ($tahun ?: date('Y')) == $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endfor; ?>
    </select>
  </div>

  <div class="col-auto">
    <button type="submit" class="btn btn-primary mb-3">Tampilkan</button>
  </div>
</form>

<span>Menampilkan data:
    <?php if ($bulan) : ?>
        <?= date('F', mktime(0, 0, 0, $bulan, 1)) . ' ' . $tahun ?>
    <?php else : ?>
        <?= date('F Y') ?>
    <?php endif; ?>
</span>
<table class="table table-striped table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Pegawai</th>
        <th>Tanggal</th>
        <th>Jam Masuk</th>
        <th>Jam Keluar</th>
        <th>Total Jam Kerja</th>
        <th>Total Keterlambatan</th>
    </tr>

    <?php if ($rekap_bulanan) : ?>

    <?php $no=1;
    foreach ($rekap_bulanan as $rekap) : ?>
        <?php
        // Menghitung jumplah jam kerja
        $timestamp_jam_masuk = strtotime($rekap['tanggal_masuk'] . ' ' . $rekap['jam_masuk']);
        $timestamp_jam_keluar = strtotime($rekap['tanggal_keluar'] . ' ' . $rekap['jam_keluar']);
        $selisih = $timestamp_jam_keluar - $timestamp_jam_masuk;
        $jam = floor($selisih / 3600);
        $selisih -= $jam * 3600;
        $menit = floor($selisih / 60);

        // Menghitung total jam keterlambatan
        $jam_masuk_real = strtotime($rekap['jam_masuk']);
        $jam_masuk_kantor = strtotime($rekap['jam_masuk_kantor']);
        $selisih_terlambat = $jam_masuk_real - $jam_masuk_kantor;
        $jam_terlambat = floor($selisih_terlambat / 3600);
        $selisih_terlambat -= $jam_terlambat * 3600;
        $menit_terlambat = floor($selisih_terlambat / 60);

        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $rekap['nama'] ?></td>
            <td><?= date('d F Y', strtotime($rekap['tanggal_masuk'])) ?></td>
            <td><?= $rekap['jam_masuk'] ?></td>
            <td><?= $rekap['jam_keluar'] ?></td>
            <td>
                <?php if ($rekap['jam_keluar'] == '00:00:00') : ?>
                    0 Jam 0 Menit
                <?php else : ?>
                    <?= $jam . ' Jam ' . $menit . ' Menit' ?>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($jam_terlambat < 0 || $menit_terlambat < 0) : ?>
                    <span class="btn btn-success">On Time</span>
                <?php else : ?>
                    <?= $jam_terlambat . ' Jam ' . $menit_terlambat . ' Menit' ?>
                <?php endif; ?>
            </td>
        </tr>    
    <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="7" class="text-center">Data tidak tersedia</td>
        </tr>
    <?php endif?>
</table>

<?= $this->endSection() ?>