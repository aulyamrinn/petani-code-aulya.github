<?php
class Manusia
{
    public string $nama;
    public int $umur;

    public function perkenalan(): void
    {
        echo "Halo, perkenalkan nama saya adalah {$this->nama}, dan saya ber-umur {$this->umur} tahun. \n";
    }

    public function berjalan(): void
    {
        echo "{$this->nama} sedang mengerjakan. \n";
    }

    public function makan(): void
    {
        echo "{$this->nama} sedang bermain. \n";
    }
}
$yusfie = new Manusia();
$yusfie->nama = "Achmad Yusfie Maualan";
$yusfie->umur = 16;

$yusfie->perkenalan();
$yusfie->berjalan();
?>
