
<?php

class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    final public function getIdentitas() {
        return $this->getNip() . " - " . $this->getNama();
    }

    public function hitungGaji() {
        return 0;
    }

    public function getJenis() {
        return "Pegawai";
    }
}

class PegawaiTetap extends Pegawai {
    public function hitungGaji() {
        return 6000000;
    }

    public function getJenis() {
        return "Tetap";
    }
}

class PegawaiKontrak extends Pegawai {
    public function hitungGaji() {
        return 4000000;
    }

    public function getJenis() {
        return "Kontrak";
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        echo "<tr>";
        echo "<td>" . $pegawai->getNip() . "</td>";
        echo "<td>" . $pegawai->getNama() . "</td>";
        echo "<td>" . $pegawai->getJenis() . "</td>";
        echo "<td>Rp " . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        ) . "</td>";
        echo "</tr>";
    }
}

$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();

echo "<h2>DATA PEGAWAI</h2>";
echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>
        <th>NIP</th>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Gaji</th>
      </tr>";

foreach ($data as $pegawai) {
    $laporan->tampilkan($pegawai);
}

echo "</table>";

?>
