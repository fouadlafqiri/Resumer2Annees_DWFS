<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Mes Contacts</h2>

<form method="post" action="index.php?action=addContact" class="mb-3">
    <input class="form-control mb-2" name="nom" placeholder="Nom">
    <input class="form-control mb-2" name="telephone" placeholder="Téléphone">
    <button class="btn btn-primary">Ajouter</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Action</th>
    </tr>
    <?php foreach ($contacts as $c): ?>
    <tr>
        <td><?= $c['nom'] ?></td>
        <td><?= $c['telephone'] ?></td>
        <td>
            <a href="index.php?action=deleteContact&id=<?= $c['id']
             ?>" class="btn btn-danger ">
                Supprimer
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
