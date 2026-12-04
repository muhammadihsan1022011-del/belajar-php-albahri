 <?php
    class kendaraan
    {
        public $warna;
        public $bensin;
        public $kecepatan;

        public function __construct($warna, $bensin, $kecepatan)
        {
            $this->warna = $warna;
            $this->bensin = $bensin;
            $this->kecepatan = $kecepatan;
        }
        public function tancapgas()
        {
            echo $this->warna . "tancapgas" . $this->kecepatan . "<br>";
        }
    }
    $mobilmerah = new kendaraan("merah", 50, 0);

    //Memanggil Method
    $mobilmerah->tancapgas();

    ?>
 
 