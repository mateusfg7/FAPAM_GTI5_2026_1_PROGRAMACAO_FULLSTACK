<?php

$host = "mariadb";
$db_name = "fullstackdb";
$user = "root";
$pass = "rootpass";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
} catch (PDOException $e) {
  die("Could not connect to the database $db_name :" . $e->getMessage());
}

$sql = "SELECT * FROM usuarios ORDER BY nome ASC";
$stmt = $pdo->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Sistema Legado - Usuários</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-8 offset-md-2">

        <div class="row">
          <div class="col-md-8 text-center">
            <h2 class="mb-4 ">Lista de Usuários</h2>
          </div>
          <div class="col-md-4 text-end">
            <button class="btn btn-sm btn-primary">Cadastrar Novo</button>
          </div>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <table class="table table-hover table-bordered mb-0">
              <thead class="table-dark">
                <tr>
                  <th>#ID</th>
                  <th>Nome</th>
                  <th>E-mail</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($usuarios) > 0): ?>
                  <?php foreach ($usuarios as $row): ?>
                    <tr>
                      <td><?php echo $row['id']; ?></td>
                      <td><?php echo $row['nome']; ?></td>
                      <td><?php echo $row['email']; ?></td>
                      <td>
                        <button class="btn btn-sm btn-primary">Editar</button>
                        <button class="btn btn-sm btn-danger">Excluir</button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center">Nenhum usuário encontrado.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

</body>

</html>