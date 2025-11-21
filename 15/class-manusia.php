<?php

class manusia {
    //property
    public $nama;
    public $umur;

    //method
    public function perkenalan ():void {
        echo "Halo , nama saya $this->nama, umur saya $this->umur tahun.\n";
  }
  public function ulangtahun():void{
    $this->umur += 1;
    echo "selamat ulang tahun , $this->nama!sekarang umur kamu $this->umur tahun.\n";
  }

  public function setNama ($nama):void{
    $this->nama = $nama;
  }
}
//memanggil nama
$manusia1 = new manusia ();
$manusia1->setNama ("aulya");
$manusia1->umur = 15;

//memanggil method
$manusia1->perkenalan();
$manusia1->ulangtahun();