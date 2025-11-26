<?php
// index.php
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <title>Generatore Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* RESET BASE */
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: radial-gradient(circle at 20% 30%, #1a1a2e, #0f0c29 80%);
      color: #e8e8f2;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 60px 20px;
      min-height: 100vh;
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
      font-size: 2.4rem;
      font-weight: 700;
      color: #b191ff;
      letter-spacing: 0.5px;
    }

    form {
      background: rgba(25, 25, 40, 0.9);
      backdrop-filter: blur(12px);
      padding: 50px 40px;
      border-radius: 20px;
      max-width: 760px;
      width: 100%;
      border: 1px solid rgba(180,150,255,0.15);
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
      transition: all 0.3s ease;
    }

    form:hover {
      box-shadow: 0 16px 45px rgba(0,0,0,0.55);
    }

    label {
      display: block;
      font-weight: 600;
      margin-top: 25px;
      margin-bottom: 8px;
      color: #d2c6ff;
      font-size: 0.95rem;
    }

    input[type="text"],
    input[type="email"],
    input[type="file"],
    select,
    textarea {
      width: 100%;
      padding: 14px 16px;
      border-radius: 12px;
      border: 1px solid #444;
      background: rgba(255,255,255,0.03);
      color: #e6e6f8;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    input::placeholder,
    textarea::placeholder {
      color: #999;
      font-style: italic;
    }

    input:hover,
    textarea:hover,
    select:hover {
      border-color: #a88cff;
    }

    input:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #c9afff;
      box-shadow: 0 0 12px rgba(180,150,255,0.4);
      background: rgba(255,255,255,0.06);
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    .row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .col { flex: 1; min-width: 150px; }

    button {
      margin-top: 40px;
      padding: 16px 26px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(45deg, #8b5cf6, #6d28d9, #9f7aea);
      background-size: 200% 200%;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      width: 100%;
      transition: all 0.4s ease;
      box-shadow: 0 6px 25px rgba(139,92,246,0.4);
    }

    button:hover {
      background-position: 100% 0;
      transform: translateY(-3px);
      box-shadow: 0 10px 35px rgba(139,92,246,0.55);
    }

    input[type="file"] {
      background: rgba(255,255,255,0.05);
      padding: 10px 12px;
      border: 1px solid #555;
      cursor: pointer;
    }

    select {
      cursor: pointer;
    }

    input[type="color"] {
      appearance: none;
      -webkit-appearance: none;
      border: 1px solid #555;
      border-radius: 10px;
      width: 100%;
      height: 45px;
      padding: 4px;
      background: rgba(255,255,255,0.05);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    input[type="color"]::-webkit-color-swatch {
      border-radius: 8px;
      border: none;
    }

    input[type="color"]::-webkit-color-swatch-wrapper {
      padding: 0;
      border-radius: 10px;
    }

    input[type="color"]:hover {
      border-color: #a88cff;
      box-shadow: 0 0 10px rgba(168,140,255,0.4);
      transform: scale(1.02);
    }

    /* SECTION DIVIDERS */
    label + input,
    label + textarea,
    label + select {
      margin-top: 4px;
    }

    @media (max-width: 600px) {
      form {
        padding: 40px 25px;
      }

      h1 {
        font-size: 2rem;
      }

      .row {
        flex-direction: column;
      }
    }

  </style>
</head>
<body>
  <form action="generate.php" method="post" enctype="multipart/form-data">
    <h1>Generatore Portfolio</h1>

    <label>Nome *</label>
    <input type="text" name="name" placeholder="Mario Rossi" required>

    <label>Email *</label>
    <input type="email" name="email" placeholder="mario.rossi@example.com" required>

    <label>LinkedIn (username o URL completo)</label>
    <input type="text" name="linkedin" placeholder="linkedin.com/in/mariorossi">

    <label>GitHub (username o URL completo)</label>
    <input type="text" name="github" placeholder="github.com/mariorossi">

    <label>Breve bio *</label>
    <textarea name="bio" rows="4" placeholder="Scrivi una breve descrizione su di te..." required></textarea>

    <label>Competenze (separate da virgola)</label>
    <input type="text" name="skills" placeholder="HTML, CSS, JavaScript, PHP">

    <label>Progetti (titolo | descrizione | link) — una riga per progetto</label>
    <textarea name="projects" rows="6" placeholder="Progetto A | Descrizione | https://esempio.com&#10;Progetto B | Altra descrizione | https://github.com/user/repo"></textarea>

    <label>Foto profilo (jpg/png, max 2MB)</label>
    <input type="file" name="avatar" accept="image/png,image/jpeg,image/jpg">

    <label>Template</label>
    <select name="template">
      <option value="minimal">Minimal</option>
      <option value="dark">Dark</option>
      <option value="modern" selected>Modern</option>
      <option value="developer">Developer</option>
      <option value="academic">Academic</option>
    </select>

    <div class="row">
      <div class="col">
        <label>Colore accent</label>
        <input type="color" name="color" value="#8b5cf6">
      </div>
      <div class="col">
        <label>Font</label>
        <input type="text" name="font" value="Inter" placeholder="Inter, Arial, Georgia">
      </div>
    </div>

    <button type="submit">Genera Portfolio</button>
  </form>
</body>
</html>
