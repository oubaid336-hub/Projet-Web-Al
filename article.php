<?php
session_start();
require 'config.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['ajouter'])) {
    $id = $_POST['id_produit'];
    if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    header("Location: panier.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: catalogue.php");
    exit();
}

$req = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$req->execute([$_GET['id']]);
$produit = $req->fetch();

if (!$produit) {
    header("Location: catalogue.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($produit['nom']); ?> — Fiche Produit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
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
            --green: #4caf7d;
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
            max-width: 700px;
            margin: 0 auto;
        }

        /* Breadcrumb */
        .breadcrumb {
            margin-bottom: 32px;
            font-size: 0.85rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }
        .breadcrumb a:hover { color: var(--amber); }
        .breadcrumb span { opacity: 0.4; }

        /* Product card */
        .product-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }
        .product-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--amber), var(--amber-light), var(--amber));
        }
        .product-body {
            padding: 40px 44px;
        }

        /* Stock badge */
        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .stock-badge.in-stock {
            background: rgba(76,175,125,0.1);
            border: 1px solid rgba(76,175,125,0.25);
            color: var(--green);
        }
        .stock-badge.low-stock {
            background: rgba(232,160,48,0.1);
            border: 1px solid rgba(232,160,48,0.25);
            color: var(--amber);
        }
        .stock-badge.out-stock {
            background: rgba(224,82,82,0.1);
            border: 1px solid rgba(224,82,82,0.25);
            color: #e05252;
        }
        .stock-badge::before { content: '●'; font-size: 0.6em; }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            line-height: 1.2;
            margin-bottom: 16px;
        }
        .description {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        /* Separator */
        .divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 28px;
        }

        /* Price row */
        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .price {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem;
            color: var(--amber);
            line-height: 1;
        }
        .price small {
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            color: var(--muted);
            font-style: normal;
        }
        .stock-count {
            font-size: 0.88rem;
            color: var(--muted);
        }
        .stock-count strong { color: var(--text); }

        /* Add to cart button */
        .btn-cart {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px 32px;
            background: var(--amber);
            color: #0f0e0c;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        }
        .btn-cart:hover {
            background: var(--amber-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(232, 160, 48, 0.25);
        }
        .btn-cart:active { transform: translateY(0); }
        .btn-cart:disabled {
            background: var(--border);
            color: var(--muted);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="breadcrumb">
            <a href="catalogue.php">Catalogue</a>
            <span>›</span>
            <span><?php echo htmlspecialchars($produit['nom']); ?></span>
        </nav>

        <div class="product-card">
            <div class="product-body">
                <?php
                $stock = (int)$produit['stock'];
                if ($stock > 10):
                ?>
                <span class="stock-badge in-stock">En stock</span>
                <?php elseif ($stock > 0): ?>
                <span class="stock-badge low-stock">Stock limité</span>
                <?php else: ?>
                <span class="stock-badge out-stock">Rupture de stock</span>
                <?php endif; ?>

                <h1><?php echo htmlspecialchars($produit['nom']); ?></h1>
                <p class="description"><?php echo htmlspecialchars($produit['description']); ?></p>

                <div class="divider"></div>

                <div class="price-row">
                    <div class="price">
                        <?php echo $produit['prix']; ?> <small>DT</small>
                    </div>
                    <div class="stock-count">
                        Stock : <strong><?php echo $produit['stock']; ?> unités</strong>
                    </div>
                </div>

                <form action="article.php?id=<?php echo $produit['id']; ?>" method="POST">
                    <input type="hidden" name="id_produit" value="<?php echo $produit['id']; ?>">
                    <button type="submit" name="ajouter" class="btn-cart" <?php if ($stock <= 0) echo 'disabled'; ?>>
                        🛒 <?php echo $stock > 0 ? 'Ajouter au panier' : 'Produit indisponible'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
