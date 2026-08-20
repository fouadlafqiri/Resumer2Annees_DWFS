
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Todo App - <?= htmlspecialchars($_SESSION['username']) ?></span>
            <div>
                <a href="?action=tasks" class="btn btn-light btn-sm me-2">Tâches</a>
                <a href="?action=logout" class="btn btn-outline-light btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Mes Catégories</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="?action=category-create" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" name="name" class="form-control" placeholder="Nouvelle catégorie" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($categories)): ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted">Aucune catégorie</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($categories as $category): ?>
                                <tr>
                                    <td><?= htmlspecialchars($category['name']) ?></td>
                                    <td>
                                        <a href="?action=category-delete&id=<?= $category['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer ?')">
                                            Supprimer
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    </body>