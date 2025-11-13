<?php
require 'db.php';

$botToken = "";

$stmt = $pdo->query("SELECT * FROM users_list");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    if ($user['exp_days'] < 1) {
        $url = "https://api.telegram.org/bot$botToken/kickChatMember?chat_id={$user['channel_ID']}&user_id={$user['user_ID']}";
        file_get_contents($url);
        $pdo->prepare("DELETE FROM users_list WHERE id=?")->execute([$user['id']]);
    } else {
        $pdo->prepare("UPDATE users_list SET exp_days = exp_days - 1 WHERE id=?")->execute([$user['id']]);
    }
}
?>