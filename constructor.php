
<?php

class kendaraan
{
    public $warna;
    public $bensin;
    public $kecepatan;

    // Constructor
    public function __construct($warna, $bensin, $kecepatan)
    {
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
    }

    // Method tancapgas
    public function tancapgas()
    {
        $this->kecepatan += 10;
        $this->bensin -= 5;

        echo "Mobil warna " . $this->warna;
        echo " melaju dengan kecepatan " . $this->kecepatan . " km/jam";
        echo " dan sisa bensin " . $this->bensin . " liter.<br>";
    }
}

// Object 1
$mobilmerah = new kendaraan("merah", 50, 0);

// Object 2
$mobilbiru = new kendaraan("biru", 100, 0);

// Object 3
$mobilhijau = new kendaraan("hijau", 75, 0);

// Memanggil method
$mobilmerah->tancapgas();
$mobilbiru->tancapgas();
$mobilhijau->tancapgas();

?>

