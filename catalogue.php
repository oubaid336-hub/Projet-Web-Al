<?php
session_start();
require 'config.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$produits    = $pdo->query("SELECT * FROM produits ORDER BY id")->fetchAll();
$nb_articles = array_sum($_SESSION['panier']);

$req  = $pdo->prepare("SELECT email FROM utilisateurs WHERE id = ?");
$req->execute([$_SESSION['utilisateur_id']]);
$user = $req->fetch();
$est_admin = strtolower($user['email']) === 'admin@test.com';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #0f0f13; --surface: #1a1a24; --border: #2a2a38; --gold: #c9a84c; --gold2: #e8c97a; --text: #e8e8f0; --muted: #6b6b88; --red: #e05c5c; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        nav { display: flex; align-items: center; justify-content: space-between; padding: 18px 40px; background: var(--surface); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
        .nav-logo { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--gold); text-decoration: none; letter-spacing: 2px; }
        .nav-liens { display: flex; gap: 8px; align-items: center; }
        .nav-liens a { color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all .2s; }
        .nav-liens a:hover { color: var(--text); background: var(--border); }
        .badge { background: var(--gold); color: #000; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 20px; margin-left: 4px; }
        .deconnexion { color: var(--red) !important; }
        .contenu { max-width: 1100px; margin: 0 auto; padding: 50px 24px; }
        .titre-page { font-family: 'Playfair Display', serif; font-size: 36px; color: var(--gold); margin-bottom: 8px; }
        .sous-titre { color: var(--muted); font-size: 15px; margin-bottom: 40px; }
        .grille { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 24px; }
        .carte { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 28px 22px; transition: transform .2s, border-color .2s; }
        .carte:hover { transform: translateY(-4px); border-color: var(--gold); }
        .carte-nom { font-family: 'Playfair Display', serif; font-size: 17px; margin-bottom: 8px; }
        .carte-desc { color: var(--muted); font-size: 13px; line-height: 1.6; margin-bottom: 16px; }
        .carte-prix { color: var(--gold); font-size: 22px; font-weight: 700; margin-bottom: 4px; }
        .carte-stock { color: var(--muted); font-size: 12px; margin-bottom: 20px; }
        .btn-voir { display: inline-block; padding: 9px 20px; background: transparent; color: var(--gold); border: 1px solid var(--gold); border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all .2s; }
        .btn-voir:hover { background: rgba(201,168,76,.1); }
    </style>
</head>
<body>

<nav>
    <a href="catalogue.php" class="nav-logo">LUXCART</a>
    <div class="nav-liens">
        <?php if ($est_admin) echo "<a href='admin.php' style='color:var(--red);border:1px solid var(--red)'>⚙️ Admin</a>"; ?>
        <a href="panier.php">🛒 Panier <?php if ($nb_articles > 0) echo "<span class='badge'>$nb_articles</span>"; ?></a>
        <a href="logout.php" class="deconnexion">Déconnexion</a>
    </div>
</nav>

<div class="contenu">
    <h1 class="titre-page">Catalogue</h1>
    <p class="sous-titre">Bienvenue <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?> — choisissez vos produits</p>

    <div class="grille">
        <?php foreach ($produits as $p) { ?>
        <div class="carte">
            <div class="carte-nom"><?php echo htmlspecialchars($p['nom']); ?></div>
            <div class="carte-desc"><?php echo htmlspecialchars($p['description']); ?></div>
            <div class="carte-prix"><?php echo $p['prix']; ?> DT</div>
            <div class="carte-stock">Stock : <?php echo $p['stock']; ?> unités</div>
            <a href="article.php?id=<?php echo $p['id']; ?>" class="btn-voir">Voir le produit →</a>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
