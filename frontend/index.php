<?php include_once __DIR__ . '/backend/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AK – Site Vitrine</title>
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            color: #f0f0f0;
            padding: 2rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 3rem 3.5rem;
            max-width: 680px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
        }

        .card h1 {
            font-size: 2.4rem;
            margin-bottom: 0.3rem;
            background: linear-gradient(90deg, #00d2ff, #928dab);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card .subtitle {
            font-size: 1.05rem;
            color: #b0aec1;
            margin-bottom: 2rem;
        }

        .card p.welcome {
            font-size: 1.15rem;
            line-height: 1.7;
            color: #d5d3e0;
            margin-bottom: 2.5rem;
        }

        .db-status {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0.85rem 1.6rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .db-status.success {
            background: rgba(0, 200, 120, 0.15);
            border: 1px solid rgba(0, 200, 120, 0.4);
            color: #00e68a;
        }

        .db-status.error {
            background: rgba(255, 60, 60, 0.15);
            border: 1px solid rgba(255, 60, 60, 0.4);
            color: #ff6b6b;
        }

        .db-status .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        .db-status.success .dot { background: #00e68a; }
        .db-status.error   .dot { background: #ff6b6b; }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%      { opacity: 0.5; transform: scale(0.85); }
        }

        .db-details {
            margin-top: 1.2rem;
            font-size: 0.85rem;
            color: #8a88a0;
        }

        footer {
            margin-top: 2.5rem;
            font-size: 0.8rem;
            color: #5e5c70;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Bienvenue – AK</h1>
    <p class="subtitle">TP Architecture Docker Multi-Conteneurs</p>

    <p class="welcome">
        Ce site vitrine est servi par un conteneur <strong>PHP 8.2 / Apache</strong>
        et communique avec un conteneur <strong>MySQL 8.0</strong>.<br>
        L'ensemble est orchestré via <strong>Docker Compose</strong>.
    </p>

    <?php if ($db_connected): ?>
        <div class="db-status success">
            <span class="dot"></span>
            Connexion MySQL réussie !
        </div>
        <p class="db-details">
            Serveur : <strong><?= htmlspecialchars($host) ?></strong> &middot;
            Base : <strong><?= htmlspecialchars($dbname) ?></strong> &middot;
            Version : <strong><?= htmlspecialchars($db_version) ?></strong>
        </p>
    <?php else: ?>
        <div class="db-status error">
            <span class="dot"></span>
            Échec de la connexion MySQL
        </div>
        <p class="db-details">
            Erreur : <?= htmlspecialchars($db_error) ?>
        </p>
    <?php endif; ?>
</div>

<footer>
    AK – Docker TP &copy; <?= date('Y') ?> &middot; PHP <?= phpversion() ?>
</footer>

</body>
</html>
