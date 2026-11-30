<?php
require_once __DIR__ . '/hewan_classes.php';
$daftarHewan = [new Kucing(), new Anjing(), new Ayam()];
foreach ($daftarHewan as $hewan) {
    bunyikan($hewan);
}
