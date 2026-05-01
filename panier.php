<?php
session_start();
require 'config.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['supprimer'])) {
    unset($_SESSION['panier'][$_POST['id_produit']]);
}

if (isset($_POST['modifier'])) {
    $id  = $_POST['id_produit'];
    $qte = $_POST['quantite'];
    if ($qte > 0) {
        $_SESSION['panier'][$id] = $qte;
    } else {
        unset($_SESSION['panier'][$id]);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:ital,wght@0,400;0,500;0,600&display=swap" rel="stylesheet">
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
            --danger-dim: rgba(224, 82, 82, 0.1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .wrapper {
            max-width: 860px;
            margin: 0 auto;
        }
        .page-header {
            margin-bottom: 40px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 24px;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
        }
        .back-link {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--amber); }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-state .icon { font-size: 56px; margin-bottom: 20px; opacity: 0.5; }
        .empty-state p { color: var(--muted); font-size: 1.1rem; margin-bottom: 28px; }
        .btn-primary {
            display: inline-block;
            padding: 13px 28px;
            background: var(--amber);
            color: #0f0e0c;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-primary:hover { background: var(--amber-light); transform: translateY(-1px); }

        /* Cart table */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 32px;
        }
        .cart-table thead tr {
            border-bottom: 2px solid var(--border);
        }
        .cart-table th {
            padding: 14px 16px;
            text-align: left;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }
        .cart-table td {
            padding: 18px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .cart-table tbody tr:hover {
            background: var(--surface);
        }
        .product-name {
            font-weight: 500;
            font-size: 1rem;
        }
        .product-price {
            color: var(--amber);
            font-weight: 600;
        }
        .subtotal {
            font-weight: 600;
            color: var(--text);
        }
        /* Quantity form */
        .qty-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qty-input {
            width: 60px;
            padding: 8px 10px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            text-align: center;
            outline: none;
            transition: border-color 0.2s;
        }
        .qty-input:focus { border-color: var(--amber); }
        .btn-update {
            padding: 8px 14px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
        }
        .btn-update:hover { border-color: var(--amber); color: var(--amber); }
        /* Delete button */
        .btn-remove {
            padding: 8px 14px;
            background: var(--danger-dim);
            border: 1px solid rgba(224, 82, 82, 0.2);
            border-radius: 6px;
            color: var(--danger);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-remove:hover { background: rgba(224, 82, 82, 0.2); }

        /* Summary footer */
        .cart-footer {
            display: flex;
            justify-content: flex-end;
        }
        .summary-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px 32px;
            min-width: 300px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            font-size: 0.95rem;
            color: var(--muted);
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            margin-bottom: 24px;
        }
        .summary-total span:first-child {
            font-weight: 600;
            font-size: 1rem;
        }
        .summary-total .amount {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--amber);
        }
        .btn-checkout {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--amber);
            color: #0f0e0c;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.02em;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-checkout:hover { background: var(--amber-light); transform: translateY(-1px); }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <h1>Mon Panier 🛒</h1>
            <a href="catalogue.php" class="back-link">← Retour au catalogue</a>
        </div>

        <?php
        if (empty($_SESSION['panier'])) {
            echo '<div class="empty-state">
                <div class="icon">🛒</div>
                <p>Votre panier est vide.</p>
                <a href="catalogue.php" class="btn-primary">Découvrir nos produits</a>
            </div>';
        } else {
            $ids = array_keys($_SESSION['panier']);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $req = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders)");
            $req->execute($ids);
            $produits = $req->fetchAll(PDO::FETCH_UNIQUE);

            $total = 0;
            $nb_articles = 0;

            echo '<table class="cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($_SESSION['panier'] as $id => $qte) {
                if (!isset($produits[$id])) continue;
                $p = $produits[$id];
                $sous_total = $p['prix'] * $qte;
                $total += $sous_total;
                $nb_articles += $qte;
                echo "<tr>
                    <td><span class='product-name'>" . htmlspecialchars($p['nom']) . "</span></td>
                    <td><span class='product-price'>{$p['prix']} DT</span></td>
                    <td>
                        <form method='POST' class='qty-form'>
                            <input type='hidden' name='id_produit' value='$id'>
                            <input type='number' name='quantite' value='$qte' min='0' class='qty-input'>
                            <button type='submit' name='modifier' class='btn-update'>Mettre à jour</button>
                        </form>
                    </td>
                    <td><span class='subtotal'>" . number_format($sous_total, 2) . " DT</span></td>
                    <td>
                        <form method='POST'>
                            <input type='hidden' name='id_produit' value='$id'>
                            <button type='submit' name='supprimer' class='btn-remove'>✕ Retirer</button>
                        </form>
                    </td>
                </tr>";
            }

            echo '</tbody></table>';

            echo '<div class="cart-footer">
                <div class="summary-box">
                    <div class="summary-row">
                        <span>Articles</span>
                        <span>' . $nb_articles . '</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="amount">' . number_format($total, 2) . ' DT</span>
                    </div>
                    <a href="commande.php" class="btn-checkout">Passer à la caisse →</a>
                </div>
            </div>';
        }
        ?>
    </div>
</body>
</html>
