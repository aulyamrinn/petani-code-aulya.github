<?php
//membuat kelas

class kucing {
   
    //atribut
public $name;
public $jenisKucing;

    //konstruktor
public function perkenalan ():void 
{
    echo " Halo, nama saya " . $this->name . " dan itu adalah jenis kucing " . $this->jeniskucing . ".\n";
}
public function berlari ():void 
{
    echo $this->name . " sedang berlari. ";
} 
public function makan ():void 
{
    echo $this->name . " sedang makan. ";
}
public function berbicara (string $kata):void
 {
    echo $this->name . " berkata: " . $kata;
}
}
//memanggil kelas
$anjing = new kucing();
$anjing->name = " mimo ";
$anjing->jenisanjingg = " persia ";

//memanggil method
$anjing->perkenalan ();
$anjing->berlari ();
$anjing->makan ();
$anjing->berbicara (" menjadi kucing yang lucu! ");