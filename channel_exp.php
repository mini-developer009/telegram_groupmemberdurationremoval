<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $channel_ID = $_POST['channel_ID'];
    $exp_days = (int)$_POST['exp_days'];
    $stmt = $pdo->prepare("UPDATE users_list SET exp_days=? WHERE channel_ID=?");
    $stmt->execute([$exp_days, $channel_ID]);
}

$channels = $pdo->query("SELECT channel_ID, channel_Name, MIN(exp_days) as exp_days
                         FROM users_list GROUP BY channel_ID, channel_Name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Channel Expiry</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Channel Expiration Control</h3>
<form method="POST">
<table class="table table-bordered">
<tr><th>Channel Name</th><th>Channel ID</th><th>Exp Days</th><th>Action</th></tr>
<?php foreach ($channels as $c): ?>
<tr>
  <td><?= htmlspecialchars($c['channel_Name']) ?></td>
  <td><?= htmlspecialchars($c['channel_ID']) ?></td>
  <td><input type="number" name="exp_days" value="<?= $c['exp_days'] ?>" class="form-control" style="width:80px"></td>
  <td>
    <input type="hidden" name="channel_ID" value="<?= $c['channel_ID'] ?>">
    <button class="btn btn-primary">Update</button>
  </td>
</tr>
<?php endforeach; ?>
</table>
</form>
</body>
</html>