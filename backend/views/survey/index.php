<?php
$sub = $_GET['sub'] ?? 'pertanyaan';

if ($sub == 'pertanyaan') {
    include __DIR__ . '/_pertanyaan.php'; 
} elseif ($sub == 'hasil') {
    include __DIR__ . '/_hasil.php';
} elseif ($sub == 'laporan') {
    include __DIR__ . '/_laporan.php';
}
?>