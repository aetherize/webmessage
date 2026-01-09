<?php
require 'db.php';

if (isset($_SESSION['user_id'])) { header("Location: inbox.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['username'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['pass'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['user'];
        header("Location: inbox.php");
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - WebMessage</title>
    <link rel="shortcut icon" href="icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container">
                <div class="columns is-centered">
                    <div class="column is-5-tablet is-4-desktop is-3-widescreen">
                        <div class="box">
                            <h1 class="title has-text-centered is-4">Connexion</h1>
                            
                            <?php if(isset($_GET['msg']) && $_GET['msg']=='created') echo "<div class='notification is-success is-light'>Compte créé ! Connectez-vous.</div>"; ?>
                            <?php if(isset($error)) echo "<div class='notification is-danger is-light'>$error</div>"; ?>
                            
                            <form method="post">
                                <div class="field">
                                    <label class="label">Identifiant</label>
                                    <div class="control">
                                        <input class="input" type="text" name="username" required placeholder="Votre identifiant">
                                    </div>
                                </div>
                                <div class="field">
                                    <label class="label">Mot de passe</label>
                                    <div class="control">
                                        <input class="input" type="password" name="password" required placeholder="Votre mot de passe">
                                    </div>
                                </div>
                                <div class="field mt-5">
                                    <button class="button is-primary is-fullwidth">Se connecter</button>
                                </div>
                            </form>
                            <p class="has-text-centered mt-4 is-size-7">
                                <a href="register.php">Créer un compte</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>