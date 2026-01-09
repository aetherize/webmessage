<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$stmt = $pdo->query("SELECT user FROM users");
$users = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destinataire = trim($_POST['recipient']);
    $topic = trim($_POST['topic']);
    $content = trim($_POST['content']);
    $senderId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE user = ?");
    $stmt->execute([$destinataire]);
    $receiver = $stmt->fetch();

    if ($receiver) {
        $stmtInsert = $pdo->prepare("INSERT INTO messages (sender_id, recipient_id, topic, content) VALUES (?, ?, ?, ?)");
        $stmtInsert->execute([$senderId, $receiver['id'], $topic, $content]);
        header("Location: inbox.php");
        exit;
    } else {
        $error = "Utilisateur introuvable.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rédaction</title>
    <link rel="shortcut icon" href="icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar has-shadow is-white">
        <div class="container">
            <div class="navbar-brand">
                <div class="navbar-item has-text-weight-bold has-text-primary is-size-4">WebMessage</div>
            </div>
            <div class="navbar-menu is-active" style="box-shadow:none;">
                <div class="navbar-end">
                    <div class="navbar-item">
                        <a href="inbox.php" class="button is-light is-small">
                            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
                            <span>Retour</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-8-tablet is-6-desktop">
                    <h1 class="title is-3 mb-5 has-text-centered">Écrire un message</h1>
                    
                    <?php if(isset($error)) echo "<div class='notification is-danger is-light'>$error</div>"; ?>
                    
                    <form method="post" class="box">
                        <div class="field">
                            <label class="label">Destinataire</label>
                            <div class="control">
                                <input class="input" type="text" name="recipient" list="user-list" required placeholder="Chercher un utilisateur..." autocomplete="off">
                                <datalist id="user-list">
                                    <?php foreach($users as $u) echo "<option value='$u'>"; ?>
                                </datalist>
                            </div>
                        </div>
                        
                        <div class="field">
                            <label class="label">Sujet</label>
                            <div class="control">
                                <input class="input" type="text" name="topic" required placeholder="Insérer le sujet du message...">
                            </div>
                        </div>
                        
                        <div class="field">
                            <label class="label">Contenu</label>
                            <div class="control">
                                <textarea class="textarea" name="content" rows="6" required placeholder="Insérer le contenu du message..."></textarea>
                            </div>
                        </div>
                        
                        <div class="field is-grouped is-grouped-right mt-5">
                            <div class="control">
                                <a href="inbox.php" class="button is-light">Annuler</a>
                            </div>
                            <div class="control">
                                <button class="button is-primary">Envoyer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>