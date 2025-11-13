<?php
require 'db.php';

$update = json_decode(file_get_contents('php://input'), true);

if (isset($update['message']['new_chat_member'])) {
    $chat = $update['message']['chat'];
    $user = $update['message']['new_chat_member'];

    $user_ID = $user['id'];
    $user_Name = $user['first_name'] ?? '';
    $channel_ID = $chat['id'];
    $channel_Name = $chat['title'];

    $stmt = $pdo->prepare("INSERT INTO users_list (user_ID, user_Name, channel_ID, channel_Name, exp_days)
                           VALUES (?, ?, ?, ?, 30)
                           ON DUPLICATE KEY UPDATE exp_days = 30");
    $stmt->execute([$user_ID, $user_Name, $channel_ID, $channel_Name]);
}
?>