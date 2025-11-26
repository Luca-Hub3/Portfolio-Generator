<?php
// generate.php

// --- Funzioni helper ---
function clean_text($s){
    return htmlspecialchars(trim($s), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function safe_filename($name){
    return preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $name);
}

// --- Funzione per colore più chiaro ---
function lighten_color($hex, $percent) {
    $hex = str_replace('#', '', $hex);
    if(strlen($hex) != 6) return '#8b5cf6'; // fallback
    
    $r = hexdec(substr($hex,0,2));
    $g = hexdec(substr($hex,2,2));
    $b = hexdec(substr($hex,4,2));

    $r = min(255, round($r + (255-$r)*$percent));
    $g = min(255, round($g + (255-$g)*$percent));
    $b = min(255, round($b + (255-$b)*$percent));

    return sprintf("#%02x%02x%02x", $r, $g, $b);
}

// --- Config ---
$baseOutput = __DIR__ . '/output/';
$uploadDir = __DIR__ . '/uploads/';

// Crea cartelle se non esistono
if (!is_dir($baseOutput)) mkdir($baseOutput, 0777, true);
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// --- Lettura dati utente con validazione ---
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$linkedin = trim($_POST['linkedin'] ?? '');
$github = trim($_POST['github'] ?? '');
$bio = trim($_POST['bio'] ?? '');
$skills = trim($_POST['skills'] ?? '');
$projectsRaw = trim($_POST['projects'] ?? '');
$template = preg_replace('/[^a-z]/', '', strtolower($_POST['template'] ?? 'minimal'));
$accent = $_POST['color'] ?? '#8b5cf6';
$font = trim($_POST['font'] ?? 'Inter');

// Validazione campi obbligatori
if(empty($name) || empty($email) || empty($bio)) {
    die("Errore: Nome, email e bio sono campi obbligatori!");
}

// --- Validazione template ---
$allowedTemplates = ['minimal','dark','modern','developer','academic'];
if (!in_array($template, $allowedTemplates)) $template = 'minimal';

// --- Processa skills ---
$skillsHtml = '';
if (!empty($skills)) {
    $skillsArr = array_filter(array_map('trim', explode(',', $skills)));
    foreach ($skillsArr as $s) {
        $skillsHtml .= '<span class="skill">' . clean_text($s) . '</span>';
    }
}

// --- Processa progetti ---
$projectsHtml = '';
if(!empty($projectsRaw)) {
    $lines = array_filter(array_map('trim', explode("\n", $projectsRaw)));
    foreach ($lines as $ln) {
        $parts = array_map('trim', explode('|', $ln));
        if(count($parts) < 2) continue;
        
        $title = $parts[0];
        $desc = $parts[1];
        $link = $parts[2] ?? '';

        $projectsHtml .= '<div class="project-card">';
        $projectsHtml .= '<h3>' . clean_text($title) . '</h3>';
        $projectsHtml .= '<p>' . nl2br(clean_text($desc)) . '</p>';
        if (!empty($link)) {
            if (!preg_match('#^https?://#i', $link)) $link = 'https://' . $link;
            $projectsHtml .= '<a href="' . clean_text($link) . '" target="_blank" rel="noopener">Vedi Progetto →</a>';
        }
        $projectsHtml .= '</div>';
    }
}

// --- Gestione avatar ---
$avatarRelative = 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&size=200&background=8b5cf6&color=fff';
$needsCopyAvatar = false;
$avatarSourcePath = '';

if (!empty($_FILES['avatar']['tmp_name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['avatar']['tmp_name'];
    if($_FILES['avatar']['size'] > 2 * 1024 * 1024) die("Errore: L'immagine è troppo grande (max 2MB)");
    
    $info = getimagesize($tmp);
    if ($info !== false) {
        $ext = image_type_to_extension($info[2]);
        $safeName = safe_filename(pathinfo($_FILES['avatar']['name'], PATHINFO_FILENAME));
        $newName = $safeName . '-' . time() . $ext;
        $dest = $uploadDir . $newName;
        if (move_uploaded_file($tmp, $dest)) {
            $needsCopyAvatar = true;
            $avatarSourcePath = $dest;
            $avatarRelative = 'assets/' . basename($dest);
        }
    }
}

// --- Crea cartella utente ---
$userDirName = 'site_' . uniqid();
$userDir = $baseOutput . $userDirName . '/';
mkdir($userDir, 0777, true);

// Copia avatar nella cartella utente se necessario
if($needsCopyAvatar && file_exists($avatarSourcePath)) {
    @mkdir($userDir . 'assets', 0777, true);
    copy($avatarSourcePath, $userDir . 'assets/' . basename($avatarSourcePath));
}

// --- Leggi template HTML ---
$templateHtmlPath = __DIR__ . "/templates/$template/index.html";
if (!file_exists($templateHtmlPath)) die("Errore: Template '$template' non trovato.");
$templateHtml = file_get_contents($templateHtmlPath);

// --- Genera CSS personalizzato ---
$accent = ltrim($accent,'#');
if(strlen($accent) != 6 || !ctype_xdigit($accent)) $accent = '8b5cf6';
$accentLight = lighten_color('#' . $accent, 0.3);

$customCss = ":root {\n";
$customCss .= "  --accent: #$accent;\n";
$customCss .= "  --accent-hover: $accentLight;\n";
$customCss .= "  --font-family: '$font', sans-serif;\n";
$customCss .= "}\n\n";

/* 👇 Aggiungiamo anche un override automatico per forzare il colore */
$customCss .= "body a, .btn, .skill, .project-card h3, h1, h2, h3, strong {
  color: #$accent !important;
}
.btn, .project-card a {
  background-color: #$accent !important;
  border-color: #$accent !important;
}
.btn:hover, .project-card a:hover {
  background-color: $accentLight !important;
}\n\n";

// Copia style.css con CSS personalizzato
$templateStylePath = __DIR__ . "/templates/$template/style.css";
if (file_exists($templateStylePath)) {
    $styleContent = file_get_contents($templateStylePath);
    $styleContent = str_replace(['{{accent}}', '{{color}}'], '#' . $accent, $styleContent);
    $styleContent = $customCss . $styleContent;
    file_put_contents($userDir . "style.css", $styleContent);
}

// --- Sostituzioni social ---
$linkedinFormatted = '';
if(!empty($linkedin)) {
    if(!preg_match('#^https?://#i', $linkedin)) {
        $linkedin = str_replace(['linkedin.com/in/', 'in/'], '', $linkedin);
        $linkedinFormatted = 'https://linkedin.com/in/' . $linkedin;
    } else {
        $linkedinFormatted = $linkedin;
    }
}

$githubFormatted = '';
if(!empty($github)) {
    if(!preg_match('#^https?://#i', $github)) {
        $github = str_replace(['github.com/', '@'], '', $github);
        $githubFormatted = 'https://github.com/' . $github;
    } else {
        $githubFormatted = $github;
    }
}

// --- Sostituisci placeholder ---
$replacements = [
    '{{name}}' => clean_text($name),
    '{{bio}}' => nl2br(clean_text($bio)),
    '{{skills}}' => $skillsHtml,
    '{{projects}}' => $projectsHtml,
    '{{avatar}}' => htmlspecialchars($avatarRelative),
    '{{accent}}' => '#' . $accent,
    '{{font}}' => clean_text($font),
    '{{email}}' => clean_text($email),
    '{{linkedin}}' => $linkedinFormatted,
    '{{github}}' => $githubFormatted,
];

$outHtml = str_replace(array_keys($replacements), array_values($replacements), $templateHtml);
file_put_contents($userDir . "index.html", $outHtml);

// --- Crea ZIP ---
$zipPath = $baseOutput . $userDirName . '.zip';
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($userDir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($files as $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($userDir));
            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();
} else {
    die("Errore nella creazione del file ZIP");
}

// --- Output pagina generata ---
$previewUrl = "output/{$userDirName}/index.html";
$downloadUrl = "output/{$userDirName}.zip";
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio Generato con Successo</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { 
  font-family: 'Inter', sans-serif; 
  background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
  color: #eee; display:flex; justify-content:center; align-items:center;
  padding:40px 20px; min-height:100vh;
}
.container { max-width:720px; width:100%; text-align:center; }
h1 { color:#d18aff; margin-bottom:20px; text-shadow:0 0 15px rgba(209,138,255,0.6); }
.card { background:rgba(30,30,50,0.9); padding:40px 30px; border-radius:20px; box-shadow:0 15px 40px rgba(0,0,0,0.6); }
.btn { display:inline-block; margin:10px; padding:14px 28px; border-radius:14px; background:linear-gradient(45deg,#b388ff,#7c4dff,#d18aff); color:#fff; text-decoration:none; font-weight:700; box-shadow:0 6px 20px rgba(179,136,255,0.4); transition:all 0.4s; }
.btn:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(179,136,255,0.7); }
.info-box { margin-top:20px; background:rgba(20,20,35,0.6); padding:10px; border-radius:10px; font-family:monospace; font-size:0.9rem; word-break:break-all; }
</style>
</head>
<body>
<div class="container">
  <h1>✨ Portfolio Generato!</h1>
  <div class="card">
    <p>Il portfolio per <strong><?php echo clean_text($name); ?></strong> è stato creato con successo.</p>
    <div>
      <a class="btn" href="<?php echo htmlspecialchars($previewUrl); ?>" target="_blank">👁️ Anteprima</a>
      <a class="btn" href="<?php echo htmlspecialchars($downloadUrl); ?>" download>📦 Scarica ZIP</a>
      <a class="btn" href="index.php">🔄 Genera Altro</a>
    </div>
    <div class="info-box"><strong>Cartella:</strong> <?php echo htmlspecialchars($userDirName); ?></div>
  </div>
</div>
</body>
</html>
