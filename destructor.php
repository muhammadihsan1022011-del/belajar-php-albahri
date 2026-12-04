
<?php

class kendaraan
{

    // Properti non-statis
    public $warna;
    public $bensin;
    public $kecepatan;

    // Properti statis
    public static $jumlah_kendaraan = 0;

    // Constructor
    public function __construct($warna, $bensin, $kecepatan)
    {
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;

        self::$jumlah_kendaraan++;
    }

    // Destructor
    public function __destruct()
    {
        echo "Objek mobil <b>{$this->warna}</b> telah dihapus dari memori komputer.<br>";
    }

    // Method kecepatan
    public function kecepatan()
    {
        echo $this->warna . " (" . $this->bensin . ") kecepatan " . $this->kecepatan . "<br>";
    }

    // Method tancapgas
    public function tancapgas()
    {
        $this->kecepatan += 10;
        $this->bensin -= 5;

        echo "Mobil " . $this->warna . " melaju dengan kecepatan " . $this->kecepatan . " km/jam.<br>";
    }

    // Method bersuara
    public function bersuara()
    {
        echo "Mobil " . $this->warna . " sedang berjalan.<br>";
    }

    // Method statis
    public static function getjumlahKendaraan()
    {
        return self::$jumlah_kendaraan;
    }
}

// Membuat objek
$mobilmerah = new kendaraan("merah", 50, 0);
$mobilkuning = new kendaraan("kuning", 60, 0);
$mobilhijau = new kendaraan("hijau", 40, 0);

// Memanggil method objek
$mobilmerah->tancapgas();
$mobilkuning->tancapgas();
$mobilhijau->tancapgas();

echo "<hr>";

// Menampilkan jumlah kendaraan
echo "Total kendaraan yang berhasil dibuat: " . kendaraan::getjumlahKendaraan() . " unit.<br>";

echo "<hr>";

// Menghapus objek
unset($mobilmerah);

// Mengecek keberadaan objek
if (isset($mobilmerah)) {
    echo "Status: Objek masih ada di memori.<br>";
    $mobilmerah->bersuara();
} else {
    echo "Objek sudah tidak ada di memori.<br>";
}

?>
