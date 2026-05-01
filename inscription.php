<?php
session_start();
require 'config.php';

if (isset($_SESSION['utilisateur_id'])) {
    header("Location: catalogue.php");
    exit();
}

if (isset($_POST['inscrire'])) {
    $nom   = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $mdp   = $_POST['mot_de_passe'];

    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
    $check->execute([':email' => $email]);

    if ($check->fetch()) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $req  = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :mdp)");
        $req->execute([':nom' => $nom, ':email' => $email, ':mdp' => $hash]);
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f0f13; --surface: #1a1a24; --border: #2a2a38;
            --gold: #c9a84c; --gold2: #e8c97a; --text: #e8e8f0;
            --muted: #6b6b88; --red: #e05c5c;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .boite { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 48px 40px; width: 100%; max-width: 420px; }
        .titre { font-family: 'Playfair Display', serif; font-size: 30px; color: var(--gold); text-align: center; letter-spacing: 3px; margin-bottom: 6px; }
        .sous-titre { color: var(--muted); font-size: 14px; text-align: center; margin-bottom: 36px; }
        .erreur { background: rgba(224,92,92,.1); border: 1px solid var(--red); color: var(--red); padding: 12px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; }
        .groupe { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 7px; }
        input { width: 100%; padding: 12px 16px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 15px; outline: none; transition: border-color .2s; }
        input:focus { border-color: var(--gold); }
        .btn { width: 100%; padding: 13px; background: var(--gold); color: #000; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 500; border: none; border-radius: 8px; cursor: pointer; margin-top: 8px; }
        .btn:hover { background: var(--gold2); }
        .sep { border: none; border-top: 1px solid var(--border); margin: 28px 0; }
        .lien { text-align: center; font-size: 14px; color: var(--muted); }
        .lien a { color: var(--gold); text-decoration: none; }
    </style>
</head>
<body>
<div class="boite">
    <div class="titre">LUXCART</div>
    <div class="sous-titre">Créer votre compte</div>

    <?php if (isset($erreur)) echo "<div class='erreur'>⚠ " . htmlspecialchars($erreur) . "</div>"; ?>

    <form action="inscription.php" method="POST">
        <div class="groupe">
            <label>Nom complet</label>
            <input type="text" name="nom" required>
        </div>
        <div class="groupe">
            <label>Adresse e-mail</label>
            <input type="email" name="email" required>
        </div>
        <div class="groupe">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>
        </div>
        <button type="submit" name="inscrire" class="btn">Créer mon compte</button>
    </form>

    <hr class="sep">
    <div class="lien">Déjà un compte ? <a href="login.php">Se connecter</a></div>
</div>
</body>
</html>
