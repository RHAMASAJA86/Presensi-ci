<?= $this->extend('admin/layout.php') ?>

<?= $this->section('content') ?>

<style>
    #map {
        height: 500px;
    }
</style>

<a href="<?= base_url('admin/lokasi_presensi') ?>" class="btn btn-primary d-inline-flex align-items-center mb-3">kembali</a>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tr>
                        <td>Nama Lokasi</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['nama_lokasi']?></td>
                    </tr>
                    <tr>
                        <td>Alamat Lokasi</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['alamat_lokasi']?></td>
                    </tr>
                    <tr>
                        <td>Tipe Lokasi</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['tipe_lokasi']?></td>
                    </tr>
                    <tr>
                        <td>Latitude</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['latitude']?></td>
                    </tr>
                    <tr>
                        <td>Longitude</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['longitude']?></td>
                    </tr>
                    <tr>
                        <td>Radius</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['radius']?></td>
                    </tr>
                    <tr>
                        <td>Zona Waktu</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['zona_waktu']?></td>
                    </tr>
                    <tr>
                        <td>jam Masuk</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['jam_masuk']?></td>
                    </tr>
                    <tr>
                        <td>Jam Pulang</td>
                        <td>:</td>
                        <td><?= $lokasi_presensi['jam_pulang']?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div id="map"></div>
    </div>
</div>

<script type="module">
    import { LeafletMap, TileLayer, Marker, Circle } from 'leaflet';

    const lat    = <?= (float) $lokasi_presensi['latitude'] ?>;
    const lng    = <?= (float) $lokasi_presensi['longitude'] ?>;
    const radius = <?= (float) $lokasi_presensi['radius'] ?>;

    const map = new LeafletMap('map').setView([lat, lng], 17);

    new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const marker = new Marker([lat, lng]).addTo(map);
    marker.bindPopup(
        '<b><?= esc($lokasi_presensi['nama_lokasi'], 'js') ?></b><br>' +
        '<?= esc($lokasi_presensi['alamat_lokasi'], 'js') ?>'
    ).openPopup();

    // Lingkaran merah = radius presensi
    const circle = new Circle([lat, lng], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.5,
        radius: radius
    }).addTo(map);
    circle.bindPopup('Radius presensi: ' + radius + ' meter');
</script>
<?= $this->endSection() ?>