
<?php

// CLASS INDUK (PARENT CLASS)

class kendaraan
{
    // PUBLIC: Bisa diakses dari mana saja
    public $warna;

    // PROTECTED: Bisa diakses class induk dan turunannya
    protected $bensin;

    // PRIVATE: Hanya bisa diakses di dalam class kendaraan
    private $kecepatan;

    // Properti statis
    public static $jumlah_kendaraan = 0;

    // CONSTRUCTOR
    public function __construct($warna, $bensin, $kecepatan)
    {
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;

        self::$jumlah_kendaraan++;

        echo "Kendaraan {$this->warna} berhasil dibuat.<br>";
    }

    // DESTRUCTOR
    public function __destruct()
    {
        echo "Objek kendaraan {$this->warna} telah dihapus.<br>";
    }

    // METHOD PUBLIC
    public function tancapgas()
    {
        $this->kecepatan += 10;
        $this->bensin -= 1;

        echo $this->warna . " tancap gas. Kecepatan: "
            . $this->kecepatan . " km/jam<br>";
    }

    // METHOD PUBLIC UNTUK MENAMPILKAN DATA
    public function tampilkanData()
    {
        echo "Warna: " . $this->warna . "<br>";
        echo "Bensin: " . $this->bensin . "<br>";
        echo "Kecepatan: " . $this->kecepatan . "<br>";
    }

    // METHOD STATIC
    public static function getJumlahKendaraan()
    {
        return self::$jumlah_kendaraan;
    }
}


// CLASS TURUNAN (CHILD CLASS)

class Kucing extends kendaraan
{
    // METHOD PUBLIC MILIK CLASS KENDARAAN
    public function tampilkanInfoKendaraan()
    {
        echo "<b>Informasi Kendaraan</b><br>";

        // PUBLIC: Bisa diakses
        echo "Warna: " . $this->warna . "<br>";

        // PROTECTED: Bisa diakses oleh class turunan
        echo "Bensin: " . $this->bensin . "<br>";

        // PRIVATE: Tidak bisa diakses langsung dari class turunan

        // Memanggil method public milik class induk
        $this->tancapgas();
    }
}


// MEMBUAT OBJEK

// Objek dari class turunan
$mobilmerah = new Kucing("merah", 6, 0);

// Objek dari class induk
$mobilhijau = new kendaraan("hijau", 7, 0);
$mobilhitam = new kendaraan("hitam", 8, 0);

echo "<hr>";

// MENGAKSES OBJEK

// Memanggil method class turunan
$mobilmerah->tampilkanInfoKendaraan();

echo "<hr>";

// Memanggil method class induk
$mobilmerah->tancapgas();
$mobilhijau->tancapgas();
$mobilhitam->tancapgas();

echo "<hr>";

// MENGAKSES PROPERTI PUBLIC

echo "Warna mobil: " . $mobilmerah->warna . "<br>";

// Protected dan private tidak bisa diakses langsung dari luar class

echo "<hr>";

// MENGAKSES PROPERTI STATIC

echo "Total kendaraan yang berhasil dibuat: "
    . kendaraan::getJumlahKendaraan() . " unit.<br>";

echo "<hr>";

// MENGHAPUS OBJEK

unset($mobilmerah);

if (isset($mobilmerah)) {
    echo "Objek masih ada di memori.<br>";
} else {
    echo "Objek kendaraan sudah tidak ada di memori.<br>";
}

?>
