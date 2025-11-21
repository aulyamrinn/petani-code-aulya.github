<?php

function checkNilai(int $nilai): string 
{
    if ($nilai >= 95) {
        return "Nilai Kamu A";
    } elseif ($nilai >= 80) {
        return "Nilai Kamu B";
    } elseif ($nilai >= 75) {
        return "Nilai Kamu C";
    } elseif ($nilai >= 60) {
        return "Nilai Kamu D";
    } else {
        return "Nilai Kamu E";
    }
}

$nilai = checkNilai(80);

echo $nilai;