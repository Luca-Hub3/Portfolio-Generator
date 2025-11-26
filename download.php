<?php
// download.php - Gestisce il download sicuro dei file ZIP generati

// Valida il parametro file
if(!isset($_GET['file'])){
    http_response_code(400);
    die("Errore: Parametro file mancante");
}

// Sanitizza il nome del file per sicurezza
$filename = basename($_GET['file']);

// Valida che sia un file .zip
if(pathinfo($filename, PATHINFO_EXTENSION) !== 'zip') {
    http_response_code(400);
    die("Errore: Solo file ZIP sono consentiti");
}

// Costruisci il path completo
$filepath = __DIR__ . DIRECTORY_SEPARATOR . 'output' . DIRECTORY_SEPARATOR . $filename;

// Verifica che il file esista
if(!file_exists($filepath)){
    http_response_code(404);
    die("Errore: File non trovato");
}

// Verifica che sia un file (non una directory)
if(!is_file($filepath)) {
    http_response_code(403);
    die("Errore: Path non valido");
}

// Imposta gli header per il download
header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: must-revalidate');
header('Pragma: public');

// Leggi e invia il file
readfile($filepath);
exit;
