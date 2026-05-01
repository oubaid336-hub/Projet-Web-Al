<?php
session_start();
require 'config.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['confirmer_commande']) && !empty($_SESSION['panier'])) {
    $ids = array_keys($_SESSION['panier']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $req = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
    $req->execute($ids);
    $produits = $req->fetchAll(PDO::FETCH_UNIQUE);

    $total = 0;
    foreach ($_SESSION['panier'] as $id => $qte) {
        if (isset($produits[$id])) $total += $produits[$id]['prix'] * $qte;
    }

    $cmd = $pdo->prepare("INSERT INTO commandes (utilisateur_id, total) VALUES (?, ?)");
    $cmd->execute([$_SESSION['utilisateur_id'], $total]);
    $commande_id = $pdo->lastInsertId();

    foreach ($_SESSION['panier'] as $id => $qte) {
        if (!isset($produits[$id])) continue;
        $ligne = $pdo->prepare("INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        $ligne->execute([$commande_id, $id, $qte, $produits[$id]['prix']]);
        $maj = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
        $maj->execute([$qte, $id]);
    }

    $_SESSION['panier'] = [];
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Commande confirmée</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
        <style>
            :root {
                --bg: #0f0e0c;
                --surface: #1a1915;
                --border: #2e2c27;
                --amber: #e8a030;
                --amber-light: #f5c060;
                --text: #f0ece3;
                --muted: #8a8470;
                --green: #4caf7d;
            }
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                background: var(--bg);
                color: var(--text);
                font-family: 'DM Sans', sans-serif;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 40px 20px;
            }
            .success-card {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 16px;
                padding: 60px 50px;
                max-width: 480px;
                width: 100%;
                text-align: center;
                position: relative;
                overflow: hidden;
            }
            .success-card::before {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--amber), var(--amber-light), var(--amber));
            }
            .icon {
                width: 80px; height: 80px;
                background: rgba(76, 175, 125, 0.1);
                border: 2px solid rgba(76, 175, 125, 0.3);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 36px;
                margin: 0 auto 28px;
            }
            h1 {
                font-family: 'Playfair Display', serif;
                font-size: 2rem;
                color: var(--text);
                margin-bottom: 14px;
            }
            p {
                color: var(--muted);
                font-size: 1rem;
                line-height: 1.6;
                margin-bottom: 36px;
            }
            .btn {
                display: inline-block;
                padding: 14px 32px;
                background: var(--amber);
                color: #0f0e0c;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 600;
                font-size: 0.95rem;
                letter-spacing: 0.02em;
                transition: background 0.2s, transform 0.15s;
            }
            .btn:hover { background: var(--amber-light); transform: translateY(-1px); }
        </style>
    </head>
    <body>
        <div class="success-card">
            <div class="icon">✓</div>
            <h1>Merci pour votre achat !</h1>
            <p>Votre commande a bien été enregistrée. Vous recevrez une confirmation prochainement.</p>
            <a href="catalogue.php" class="btn">Retourner à la boutique</a>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la commande</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f0e0c;
            --surface: #1a1915;
            --surface2: #222018;
            --border: #2e2c27;
            --amber: #e8a030;
            --amber-light: #f5c060;
            --text: #f0ece3;
            --muted: #8a8470;
            --danger: #e05252;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 52px 44px;
            max-width: 460px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--amber), var(--amber-light), var(--amber));
        }
        .cart-icon {
            font-size: 44px;
            margin-bottom: 24px;
            display: block;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            margin-bottom: 12px;
        }
        p {
            color: var(--muted);
            font-size: 1rem;
            margin-bottom: 36px;
            line-height: 1.6;
        }
        .actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn-confirm {
            padding: 15px 32px;
            background: var(--amber);
            color: #0f0e0c;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-confirm:hover { background: var(--amber-light); transform: translateY(-1px); }
        .btn-back {
            display: inline-block;
            padding: 14px 32px;
            background: transparent;
            color: var(--muted);
            text-decoration: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: border-color 0.2s, color 0.2s;
        }
        .btn-back:hover { border-color: var(--amber); color: var(--amber); }
    </style>
</head>
<body>
    <div class="card">
        <span class="cart-icon">🛍️</span>
        <h1>Confirmer la commande</h1>
        <p>Êtes-vous prêt à finaliser votre achat ? Votre commande sera traitée immédiatement.</p>
        <div class="actions">
            <form method="POST">
                <button type="submit" name="confirmer_commande" class="btn-confirm" style="width:100%">
                    ✓ Oui, je confirme ma commande
                </button>
            </form>
            <a href="panier.php" class="btn-back">← Retourner au panier</a>
        </div>
    </div>
</body>
</html>
