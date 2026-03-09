<?php
include "Mahasiswa.php";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2023.15211', 'Rigel', 'Teknik Informatika');

$data = $mahasiswaTI->getData();

echo "<div style='border:1px solid black; padding:10px; width:350px;'>";
echo "<b>Data Mahasiswa:</b><br>";
echo "NIM: " . $data['nim'] . "<br>";
echo "Nama: " . $data['nama'] . "<br>";
echo "Program Studi: " . $data['programStudi'] . "<br>";
echo "</div>";
?>