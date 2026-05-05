<?php
require_once 'db.php';

function getPost($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salva'])) {
    $modello = getPost('modello');
    $marca   = getPost('marca');
    $anno    = (int) getPost('anno');

    $insert = $database->prepare(
        "INSERT INTO veicoli (modello, marca, anno) VALUES (:modello, :marca, :anno)"
    );
    $insert->execute([
        'modello' => $modello,
        'marca' => $marca,
        'anno' => $anno
    ]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (!empty($_GET['delete_id'])) {
    $delete = $database->prepare("DELETE FROM veicoli WHERE id = :id");
    $delete->execute(['id' => (int)$_GET['delete_id']]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$list = $database->query("SELECT * FROM veicoli ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Veicoli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-secondary">

<header class="bg-dark text-white py-3 mb-4 shadow-sm">
    <div class="container">
        <h4 class="mb-0">Pannello Gestione Auto</h4>
    </div>
</header>

<div class="container">

    <div class="card mb-4 shadow">
        <div class="card-body">
            <h6 class="card-title mb-3">Aggiungi un veicolo</h6>
            <form method="POST" class="row gy-2 gx-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="modello" class="form-control" placeholder="Modello" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="marca" class="form-control" placeholder="Marca" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="anno" class="form-control" placeholder="Anno" min="1900" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="salva" class="btn btn-success w-100">Salva</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-striped align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Modello</th>
                    <th>Marca</th>
                    <th>Anno</th>
                    <th>Stato</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $item): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= htmlspecialchars($item['modello']) ?></td>
                    <td><?= htmlspecialchars($item['marca']) ?></td>
                    <td><?= $item['anno'] ?></td>
                    <td>
                        <span class="badge bg-secondary">
                            <?= htmlspecialchars($item['stato']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="?delete_id=<?= $item['id'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Eliminare questo veicolo?')">
                           Elimina
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>