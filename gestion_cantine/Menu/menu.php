<?php 

require_once '../config.php';
session_start();
// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../index.php');
//     exit();
// }

// Requête corrigée pour récupérer les plats
$req = $pdo->prepare("SELECT id, nom, prix, description FROM gcantine.plats ORDER BY nom");
$req->execute();
$menu_items = $req->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Cantine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 768px) {
            .grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .card figure {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card figure img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card:hover figure img {
            transform: scale(1.1);
        }

        .card-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card-title {
            font-size: 1.5rem;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .text-primary {
            color: #667eea;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .card-body p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-actions {
            margin-top: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn span {
            display: inline-block;
            width: 20px;
            height: 20px;
        }

        .icon-arrow {
            border: solid white;
            border-width: 0 2px 2px 0;
            display: inline-block;
            padding: 4px;
            transform: rotate(-45deg);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-size: 1.2rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeIn 0.5s ease forwards;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }
        .card:nth-child(5) { animation-delay: 0.5s; }
        .card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🍽️ Notre Menu</h1>
        
        <?php if (empty($menu_items)): ?>
            <div class="empty-state">
                <p>Aucun plat disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach($menu_items as $item): ?>
                    <div class="card">
                        <figure>
                            <img src="assets/img/free-blog-1.png" alt="<?= htmlspecialchars($item['nom']) ?>" />
                        </figure>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['nom']) ?></h5>
                            <p class="text-primary"><?= number_format($item['prix'], 2) ?> DH</p>
                            <p><?= htmlspecialchars($item['description'] ?? 'Délicieux plat de notre cantine') ?></p>
                            <div class="card-actions">
                                <a href="commander.php?id=<?= $item['id'] ?>" class="btn">
                                    Commander
                                    <span class="icon-arrow"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html> 