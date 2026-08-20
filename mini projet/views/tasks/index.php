
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Todo App - <?= htmlspecialchars($_SESSION['username']) ?></span>
            <div>
                <a href="?action=categories" class="btn btn-light btn-sm me-2">Catégories</a>
                <a href="?action=logout" class="btn btn-outline-light btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Mes Tâches</h2>
        
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="?action=task-create" class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="title" class="form-control" placeholder="Nouvelle tâche" required>
                    </div>
                    <div class="col-md-4">
                        <select name="category_id" class="form-select">
                            <option value="">Sans catégorie</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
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
                            <th>Tâche</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($tasks)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucune tâche</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($tasks as $task): ?>
                                <tr class="<?= $task['completed'] ? 'table-secondary' : '' ?>">
                                    <td style="<?= $task['completed'] ? 'text-decoration: line-through;' : '' ?>">
                                        <?= htmlspecialchars($task['title']) ?>
                                    </td>
                                    <td>
                                        <?php if($task['category_name']): ?>
                                            <span class="badge bg-info"><?= htmlspecialchars($task['category_name']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $task['completed'] ? 'bg-success' : 'bg-warning' ?>">
                                            <?= $task['completed'] ? 'Faite' : 'En cours' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?action=task-toggle&id=<?= $task['id'] ?>" 
                                           class="btn btn-sm <?= $task['completed'] ? 'btn-secondary' : 'btn-success' ?>">
                                            <?= $task['completed'] ? 'Réactiver' : 'Terminer' ?>
                                        </a>
                                        <a href="?action=task-delete&id=<?= $task['id'] ?>" 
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