<?php
require_once "Basisdata.php";

class Tiket extends Koneksi {

    public function getSemuaTiket() {
        $query = "SELECT * FROM tiket_wisata ORDER BY tanggal_kunjungan ASC";
        $hasil = $this->koneksi->query($query);

        $data = [];
        while ($row = $hasil->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}
?>
