<?php
session_start();
require 'config.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: loginadmin.php");
    exit();
}

$req = $pdo->prepare("SELECT email FROM utilisateurs WHERE id = ?");
$req->execute([$_SESSION['utilisateur_id']]);
$user = $req->fetch();

if (strtolower($user['email']) !== 'admin@test.com') {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8"><title>Accès refusé</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
        <style>
            * { margin:0; padding:0; box-sizing:border-box; }
            body { background:#0f0e0c; color:#f0ece3; font-family:'DM Sans',sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; }
            .box { text-align:center; }
            .box h1 { font-family:'Playfair Display',serif; font-size:2rem; color:#e05252; margin-bottom:16px; }
            .box p { color:#8a8470; margin-bottom:28px; }
            .box a { color:#e8a030; text-decoration:none; border:1px solid #e8a030; padding:10px 24px; border-radius:8px; }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>⛔ Accès Interdit</h1>
            <p>Vous n'êtes pas autorisé à accéder à cette page.</p>
            <a href="catalogue.php">Retourner au catalogue</a>
        </div>
    </body>
    </html>
    <?php
    exit();
}

$message = "";

if (isset($_POST['ajouter_produit'])) {
    $req = $pdo->prepare("INSERT INTO produits (nom, prix, description, stock) VALUES (?, ?, ?, ?)");
    $req->execute([$_POST['nom'], $_POST['prix'], $_POST['description'], $_POST['stock']]);
    $message = ['type' => 'success', 'text' => 'Produit ajouté avec succès.'];
}

if (isset($_POST['supprimer_produit'])) {
    try {
        $req = $pdo->prepare("DELETE FROM produits WHERE id = ?");
        $req->execute([$_POST['id_produit']]);
        $message = ['type' => 'success', 'text' => 'Produit supprimé.'];
    } catch (Exception $e) {
        $message = ['type' => 'error', 'text' => 'Impossible de supprimer : produit déjà commandé.'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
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
            --success: #4caf7d;
            --success-dim: rgba(76, 175, 125, 0.1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        /* Sidebar layout */
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 32px 0;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 0 24px 32px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 24px;
        }
        .sidebar-brand span {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            display: block;
        }
        .sidebar-brand small { color: var(--muted); font-size: 0.78rem; }
        .nav-item {
            display: block;
            padding: 12px 24px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s, background 0.2s;
            border-left: 2px solid transparent;
        }
        .nav-item:hover, .nav-item.active {
            color: var(--amber);
            background: rgba(232, 160, 48, 0.06);
            border-left-color: var(--amber);
        }
        .nav-section {
            padding: 8px 24px 6px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--border);
            margin-top: 12px;
        }

        /* Main content */
        .main {
            flex: 1;
            padding: 40px 40px;
            overflow-x: auto;
        }
        .page-header {
            margin-bottom: 36px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
        }
        .header-meta {
            font-size: 0.85rem;
            color: var(--muted);
        }
        .header-meta strong { color: var(--amber); }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 28px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-success { background: var(--success-dim); border: 1px solid rgba(76, 175, 125, 0.25); color: var(--success); }
        .alert-error { background: var(--danger-dim); border: 1px solid rgba(224, 82, 82, 0.25); color: var(--danger); }

        /* Sections */
        .section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px 32px;
            margin-bottom: 28px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }
        input[type="text"], input[type="number"], textarea {
            padding: 11px 14px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus, textarea:focus { border-color: var(--amber); }
        textarea { resize: vertical; min-height: 90px; }
        .btn-add {
            margin-top: 8px;
            padding: 13px 26px;
            background: var(--amber);
            color: #0f0e0c;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-add:hover { background: var(--amber-light); transform: translateY(-1px); }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead tr { border-bottom: 2px solid var(--border); }
        th {
            padding: 12px 14px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }
        td {
            padding: 14px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-pending { background: rgba(232,160,48,0.15); color: var(--amber); }
        .badge-done { background: var(--success-dim); color: var(--success); }

        .btn-delete {
            padding: 7px 14px;
            background: var(--danger-dim);
            border: 1px solid rgba(224,82,82,0.2);
            border-radius: 6px;
            color: var(--danger);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-delete:hover { background: rgba(224,82,82,0.2); }
    </style>
</head>
<body>
<div class="layout">
    <nav class="sidebar">
        <div class="sidebar-brand">
            <span>👑 Admin</span>
            <small><?php echo htmlspecialchars($user['email']); ?></small>
        </div>
        <span class="nav-section">Navigation</span>
        <a href="#produits" class="nav-item active">📦 Produits</a>
        <a href="#commandes" class="nav-item">🚚 Commandes</a>
        <a href="#clients" class="nav-item">👥 Clients</a>
        <span class="nav-section">Liens</span>
        <a href="catalogue.php" class="nav-item">🛍️ Catalogue</a>
        <a href="logout.php" class="nav-item">🚪 Déconnexion</a>
    </nav>

    <main class="main">
        <div class="page-header">
            <h1>Panneau d'Administration</h1>
            <div class="header-meta">Connecté en tant que <strong><?php echo htmlspecialchars($user['email']); ?></strong></div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message['type']; ?>">
                <?php echo htmlspecialchars($message['text']); ?>
            </div>
        <?php endif; ?>

        <!-- Add product -->
        <div class="section" id="ajouter">
            <div class="section-title">➕ Ajouter un produit</div>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom du produit</label>
                        <input type="text" name="nom" required placeholder="Ex: T-shirt coton">
                    </div>
                    <div class="form-group">
                        <label>Prix (DT)</label>
                        <input type="number" step="0.01" name="prix" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" required placeholder="0">
                    </div>
                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description" required placeholder="Description du produit..."></textarea>
                    </div>
                </div>
                <button type="submit" name="ajouter_produit" class="btn-add">+ Ajouter le produit</button>
            </form>
        </div>

        <!-- Products table -->
        <div class="section" id="produits">
            <div class="section-title">📦 Produits</div>
            <table>
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php
                $produits = $pdo->query("SELECT * FROM produits ORDER BY id DESC")->fetchAll();
                foreach ($produits as $p): ?>
                    <tr>
                        <td style="color:var(--muted)">#<?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['nom']); ?></td>
                        <td style="color:var(--amber);font-weight:600"><?php echo $p['prix']; ?> DT</td>
                        <td><?php echo $p['stock']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="id_produit" value="<?php echo $p['id']; ?>">
                                <button type="submit" name="supprimer_produit" class="btn-delete">✕ Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Orders table -->
        <div class="section" id="commandes">
            <div class="section-title">🚚 Commandes</div>
            <table>
                <thead>
                    <tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th></tr>
                </thead>
                <tbody>
                <?php
                $commandes = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC")->fetchAll();
                foreach ($commandes as $c): ?>
                    <tr>
                        <td style="color:var(--muted)">#<?php echo $c['id']; ?></td>
                        <td>Client #<?php echo $c['utilisateur_id']; ?></td>
                        <td style="color:var(--muted)"><?php echo $c['date_commande']; ?></td>
                        <td style="font-weight:600"><?php echo $c['total']; ?> DT</td>
                        <td><span class="badge badge-pending"><?php echo htmlspecialchars($c['statut']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Clients table -->
        <div class="section" id="clients">
            <div class="section-title">👥 Clients</div>
            <table>
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Email</th></tr>
                </thead>
                <tbody>
                <?php
                $users = $pdo->query("SELECT * FROM utilisateurs ORDER BY id")->fetchAll();
                foreach ($users as $u): ?>
                    <tr>
                        <td style="color:var(--muted)">#<?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['nom']); ?></td>
                        <td style="color:var(--muted)"><?php echo htmlspecialchars($u['email']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
