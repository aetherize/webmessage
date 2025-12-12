<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) exit;

$myId = $_SESSION['user_id'];

$sql = "SELECT m.*, u.user as sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE m.recipient_id = ? 
        ORDER BY m.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$myId]);
$messages = $stmt->fetchAll();

if (count($messages) == 0) {
    echo "<div class='p-5 has-text-centered has-text-grey'>Aucun message reçu pour le moment.</div>";
} else {
    echo '<div class="table-container mb-0">';
    echo '<table class="table is-fullwidth is-striped is-hoverable mb-0">';
    echo '<thead><tr><th width="25%">De</th><th>Sujet</th><th width="20%" class="has-text-right">Date</th></tr></thead><tbody>';
    foreach ($messages as $msg) {
        $safeSender = htmlspecialchars($msg['sender_name']);
        $safetopic = htmlspecialchars($msg['topic']);
        $safeContent = htmlspecialchars($msg['content']); 
        $safeDate = $msg['created_at'];
        
        echo "<tr class='message-row' style='cursor:pointer;'
                  data-sender='$safeSender' 
                  data-topic='$safetopic' 
                  data-content='$safeContent' 
                  data-date='$safeDate'>";
        echo "<td class='has-text-weight-bold has-text-primary'>$safeSender</td>";
        echo "<td>$safetopic</td>";
        echo "<td class='is-size-7 has-text-grey has-text-right'>$safeDate</td>";
        echo "</tr>";
    }
    echo '</tbody></table>';
    echo '</div>';
}
?>