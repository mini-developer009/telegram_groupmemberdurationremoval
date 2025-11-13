<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['exp_days'] as $id => $days) {
        $stmt = $pdo->prepare("UPDATE users_list SET exp_days = ? WHERE id = ?");
        $stmt->execute([(int)$days, (int)$id]);
    }
}

$users = $pdo->query("SELECT * FROM users_list ORDER BY channel_Name, user_Name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Telegram Users Management</h3>
<form method="POST">
<table class="table table-bordered">
<tr><th>User Name</th><th>Channel</th><th>Exp Days</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= htmlspecialchars($u['user_Name']) ?></td>
  <td><?= htmlspecialchars($u['channel_Name']) ?></td>
  <td><input type="number" name="exp_days[<?= $u['id'] ?>]" value="<?= $u['exp_days'] ?>" class="form-control" style="width:80px"></td>
</tr>
<?php endforeach; ?>
</table>
<button class="btn btn-primary">Update</button>
</form>
</body>
</html>