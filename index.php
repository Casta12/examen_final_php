<?php
require __DIR__ . '/config.php';

// Mensajes para el usuario
$flash = ['tipo' => null, 'msg' => null];

// Crear
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
  $nombre = trim($_POST['nombre'] ?? '');
  $correo = trim($_POST['correo'] ?? '');

  if ($nombre === '' || $correo === '') {
    $flash = ['tipo' => 'error', 'msg' => 'Nombre y correo son obligatorios.'];
  } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $flash = ['tipo' => 'error', 'msg' => 'Correo inválido.'];
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo) VALUES (?, ?)");
      $stmt->execute([$nombre, $correo]);
      $flash = ['tipo' => 'ok', 'msg' => 'Usuario agregado.'];
    } catch (PDOException $e) {
      // 1062 = duplicate entry (por el UNIQUE del correo)
      if ($e->getCode() === '23000') {
        $flash = ['tipo' => 'error', 'msg' => 'Ese correo ya está registrado.'];
      } else {
        $flash = ['tipo' => 'error', 'msg' => 'Error al agregar: ' . $e->getMessage()];
      }
    }
  }
}

// Actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
  $id     = (int)($_POST['id'] ?? 0);
  $nombre = trim($_POST['nombre'] ?? '');
  $correo = trim($_POST['correo'] ?? '');

  if ($id <= 0 || $nombre === '' || $correo === '') {
    $flash = ['tipo' => 'error', 'msg' => 'Todos los campos son obligatorios.'];
  } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $flash = ['tipo' => 'error', 'msg' => 'Correo inválido.'];
  } else {
    try {
      $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
      $stmt->execute([$nombre, $correo, $id]);
      $flash = ['tipo' => 'ok', 'msg' => 'Usuario actualizado.'];
      header("Location: index.php"); // salir del modo edición
      exit;
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        $flash = ['tipo' => 'error', 'msg' => 'Ese correo ya está registrado.'];
      } else {
        $flash = ['tipo' => 'error', 'msg' => 'Error al actualizar: ' . $e->getMessage()];
      }
    }
  }
}

// Eliminar (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $flash = ['tipo' => 'ok', 'msg' => 'Usuario eliminado.'];
  }
}

// ¿Modo edición?
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_user = null;
if ($edit_id > 0) {
  $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
  $stmt->execute([$edit_id]);
  $edit_user = $stmt->fetch();
  if (!$edit_user) $edit_id = 0;
}

// Traer lista
$usuarios = $pdo->query("SELECT id, nombre, correo FROM usuarios ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Gestion de usuarios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { --bg:#f6f7f8; --card:#ffffff; --border:#e5e7eb; --txt:#111827; --muted:#6b7280; --primary:#4caf50; }
    *{box-sizing:border-box;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,"Noto Sans","Apple Color Emoji","Segoe UI Emoji";}
    body{margin:0;background:var(--bg);color:var(--txt);}
    .container{max-width:900px;margin:40px auto;padding:0 16px;}
    h1{font-size:40px;text-align:center;margin:10px 0 24px 0;}
    .form-row{display:flex;gap:12px;justify-content:center;margin-bottom:28px;}
    input[type="text"], input[type="email"]{
      width:280px;padding:10px 12px;border:1px solid var(--border);border-radius:6px;background:#fff;outline:none;
    }
    .btn{padding:10px 14px;border:none;border-radius:6px;cursor:pointer;font-weight:600;}
    .btn-primary{background:var(--primary);color:#fff;}
    .btn-link{background:none;border:none;color:#2563eb;text-decoration:underline;cursor:pointer;padding:0;font:inherit;}
    .card{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:22px;}
    h2{text-align:center;margin:0 0 16px 0;}
    table{width:100%;border-collapse:collapse;}
    th, td{border:1px solid var(--border);padding:12px 10px;text-align:left;}
    th{background:#fafafa;}
    .acciones{display:flex;gap:10px;}
    .muted{color:var(--muted);font-size:14px;text-align:center;margin-top:6px;}
    .flash{max-width:900px;margin:0 auto 16px auto;padding:12px;border-radius:8px;text-align:center;}
    .flash.ok{background:#e8f5e9;border:1px solid #c8e6c9;}
    .flash.error{background:#fdecea;border:1px solid #f5c2c0;}
  </style>
</head>
<body>
  <div class="container">
    <h1>Gestion de usuarios</h1>

    <?php if ($flash['tipo']): ?>
      <div class="flash <?= $flash['tipo'] === 'ok' ? 'ok' : 'error' ?>">
        <?= h($flash['msg']) ?>
      </div>
    <?php endif; ?>

    <!-- Formulario superior (Agregar o Editar) -->
    <form method="post" class="form-row" autocomplete="off">
      <input type="<?= $edit_id ? 'hidden' : 'hidden' ?>" name="id" value="<?= h($edit_user['id'] ?? '') ?>">      
      <input type="text"   name="nombre" placeholder="Nombre" value="<?= h($edit_user['nombre'] ?? '') ?>" required>
      <input type="email"  name="correo" placeholder="Correo" value="<?= h($edit_user['correo'] ?? '') ?>" required>
      <input type="hidden" name="action" value="<?= $edit_id ? 'update' : 'create' ?>">
      <button class="btn btn-primary" type="submit">
        <?= $edit_id ? 'Guardar Cambios' : 'Agregar Usuario' ?>
      </button>
    </form>
    <?php if ($edit_id): ?>
      <div class="muted">Editando ID <?= h($edit_id) ?> — <a href="index.php">cancelar</a></div>
    <?php endif; ?>

    <!-- Lista -->
    <div class="card" style="margin-top:22px">
      <h2>Lista de Usuarios</h2>
      <table>
        <thead>
          <tr>
            <th style="width:80px">ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th style="width:160px">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$usuarios): ?>
            <tr><td colspan="4" class="muted">Sin registros.</td></tr>
          <?php endif; ?>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td><?= h($u['id']) ?></td>
              <td><?= h($u['nombre']) ?></td>
              <td><?= h($u['correo']) ?></td>
              <td>
                <div class="acciones">
                  <a href="index.php?edit=<?= h($u['id']) ?>">Editar</a>
                  <form method="post" onsubmit="return confirm('¿Eliminar este usuario?');" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= h($u['id']) ?>">
                    <button type="submit" class="btn-link">Eliminar</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
