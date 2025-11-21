<?php

function checkNilai(int $nilai): string {
    if ($nilai >= 90) {
        return "nilai A";
    } elseif ($nilai >= 80) {
        return "nilai B";
    }elseif ($nilai >= 70) {
        return "nilai C";
    } else {
        return "nilai D";
    }
}

$nilai = checknilai (80);
echo $nilai;