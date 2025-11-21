
<?php
class Kucing
{
    public string $nama;
    public string $jenisKucing;

     public function perkenalan(): void
    {
        echo "Halo, perkenalkan ini kucing saya yang bernama {$this->nama}, dan Kucing saya sudah ber-umur {$this->umur} tahun. \n";
    }
    public function jenisKucing(): void
    {
        echo "kucing saya ini kucing berjenis {$this->jenisKucing}.\n";
    }
    public function makan(): void
    {
        echo "{$this->nama} sedang makan.\n";
    }
    public function berlari(): void
    {
        echo "{$this->nama} sedang berlari.\n";
    }
}

$cuca = new Kucing();
$cuca->nama = "Cucaaa";
$cuca->umur = 1;
$cuca->jenisKucing = "Anggora";

$cuca->perkenalan();
$cuca->jenisKucing();
$cuca->makan();
$cuca->berlari();
?>
