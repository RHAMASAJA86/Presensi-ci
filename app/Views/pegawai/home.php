<?= $this->extend('pegawai/layout.php') ?>

<?= $this->section('content') ?>

<style>
    .parent-clock {
        display:grid;
        grid-template-columns: auto auto auto auto auto;
        font-size: 35px;
        font-weight: bold;
        justify-content: center;
    }
</style>
<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Presensi Masuk</div>
            <?php if ($cek_presensi < 1) : ?>
            <div class="card-body text-center">
                <div class="fw-bold"><?= date('d F Y')?></div>
                <div class="parent-clock">
                    <div id="jam-masuk"></div>
                    <div>:</div>
                    <div id="menit-masuk"></div>
                    <div>:</div>
                    <div id="detik-masuk"></div>
                </div>
                <form method="POST" action="<?= base_url('pegawai/presensi_masuk') ?>">
                    <?php 
                        if ($lokasi_presensi['zona_waktu'] == 'WIB') {
                            date_default_timezone_set('Asia/Jakarta');
                        } elseif ($lokasi_presensi['zona_waktu'] == 'WITA') {
                            date_default_timezone_set('Asia/Makassar');
                        } elseif ($lokasi_presensi['zona_waktu'] == 'WIT') {
                            date_default_timezone_set('Asia/Jayapura');
                        }
                    ?>
                    
                    <input type="hidden" name="latitude_kantor" value="<?= $lokasi_presensi['latitude'] ?>">
                    <input type="hidden" name="longitude_kantor" value="<?= $lokasi_presensi['longitude'] ?>">
                    <input type="hidden" name="radius" value="<?= $lokasi_presensi['radius'] ?>">

                    <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                    <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">

                    <input type="hidden" name="tanggal_masuk" value="<?= date('Y-m-d') ?>">
                    <input type="hidden" name="jam_masuk" value="<?= date('H:i:s') ?>">
                    <input type="hidden" name="id_pegawai" value="<?= session()->get('id_pegawai') ?>">
                    <button class="btn btn-primary mt-3">Masuk</button>
                </form>
            </div>
            <?php else : ?>
                <div class="card-body text-center">
                    <i class="lni lnis-check text-success" style="font-size: 50px;"></i>
                    <h5 class="text-center">Anda sudah melakukan presensi masuk hari ini</h5>
                </div>
            <?php endif; ?>    
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Presensi Keluar</div>
            <?php
            $sudah_masuk  = !empty($ambil_presensi_masuk);
            $sudah_keluar = $sudah_masuk
                && !empty($ambil_presensi_masuk['tanggal_keluar'])
                && $ambil_presensi_masuk['tanggal_keluar'] != '0000-00-00';
            ?>

            <?php if (!$sudah_masuk) : ?>
                <!-- Kondisi 1: belum presensi masuk -->
                <div class="card-body text-center">
                    <h5 class="text-muted mt-4">Anda belum melakukan presensi masuk hari ini</h5>
                </div>

            <?php elseif ($sudah_keluar) : ?>
                <!-- Kondisi 3: sudah presensi keluar -->
                <div class="card-body text-center">
                    <i class="lni lnis-check text-success" style="font-size: 50px;"></i>
                    <h5 class="text-center">Anda sudah melakukan presensi keluar hari ini</h5>
                </div>

            <?php else : ?>
                <div class="card-body text-center">
                    <div class="fw-bold"><?= date('d F Y')?></div>
                    <div class="parent-clock">
                        <div id="jam-keluar"></div>
                        <div>:</div>
                        <div id="menit-keluar"></div>
                        <div>:</div>
                        <div id="detik-keluar"></div>
                    </div>
                    <form method="POST" action="<?= base_url('pegawai/presensi_keluar/' . $ambil_presensi_masuk['id']) ?>">
                        <?php 
                            if ($lokasi_presensi['zona_waktu'] == 'WIB') {
                                date_default_timezone_set('Asia/Jakarta');
                            } elseif ($lokasi_presensi['zona_waktu'] == 'WITA') {
                                date_default_timezone_set('Asia/Makassar');
                            } elseif ($lokasi_presensi['zona_waktu'] == 'WIT') {
                                date_default_timezone_set('Asia/Jayapura');
                            }
                        ?>
                        
                        <input type="hidden" name="latitude_kantor" value="<?= $lokasi_presensi['latitude'] ?>">
                        <input type="hidden" name="longitude_kantor" value="<?= $lokasi_presensi['longitude'] ?>">
                        <input type="hidden" name="radius" value="<?= $lokasi_presensi['radius'] ?>">

                        <input type="hidden" name="latitude_pegawai" id="latitude_pegawai">
                        <input type="hidden" name="longitude_pegawai" id="longitude_pegawai">

                        <input type="hidden" name="tanggal_keluar" value="<?= date('Y-m-d') ?>">
                        <input type="hidden" name="jam_keluar" value="<?= date('H:i:s') ?>">
                        <button class="btn btn-danger mt-3">Keluar</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-2"></div>
</div>

<script>
    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.innerHTML = value;
    }

    function formatWaktu(waktu) {
        return waktu < 10 ? "0" + waktu : waktu;
    }

    function updateJam() {
        const waktu = new Date();
        const jam   = formatWaktu(waktu.getHours());
        const menit = formatWaktu(waktu.getMinutes());
        const detik = formatWaktu(waktu.getSeconds());

        setText("jam-masuk", jam);
        setText("menit-masuk", menit);
        setText("detik-masuk", detik);

        setText("jam-keluar", jam);
        setText("menit-keluar", menit);
        setText("detik-keluar", detik);
    }

    updateJam();
    window.setInterval(updateJam, 1000);

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            alert("Browser anda tidak mendukung geolocation");
        }
    }

    function showPosition(position) {
        const lat = document.getElementById('latitude_pegawai');
        const lng = document.getElementById('longitude_pegawai');
        if (lat) lat.value = position.coords.latitude;
        if (lng) lng.value = position.coords.longitude;
    }

    getLocation();
</script>

<?= $this->endSection() ?>