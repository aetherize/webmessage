<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (user, pass) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        header("Location: index.php?msg=created");
        exit;
    } catch (Exception $e) {
        $error = "L'identifiant '$username' est déjà pris.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - WebMessage</title>
    <link rel="shortcut icon" href="icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="css/style.css"></head>
<body>
    <section class="hero is-fullheight">
        <div class="hero-body">
            <div class="container">
                <div class="columns is-centered">
                    <div class="column is-5-tablet is-4-desktop is-3-widescreen">
                        <div class="box">
                            <h1 class="title has-text-centered is-4">Inscription</h1>
                            
                            <?php if(isset($error)) echo "<div class='notification is-danger is-light'>$error</div>"; ?>
                            
                            <form method="post">
                                <div class="field">
                                    <label class="label">Identifiant</label>
                                    <div class="control">
                                        <input class="input" type="text" name="username" required placeholder="Choisissez un identifiant">
                                    </div>
                                </div>
                                <div class="field">
                                    <label class="label">Mot de passe</label>
                                    <div class="control">
                                        <input class="input" type="password" name="password" required placeholder="Choisissez un mot de passe">
                                    </div>
                                </div>
                                <div class="field mt-5">
                                    <button class="button is-primary is-fullwidth">S'inscrire</button>
                                </div>
                            </form>
                            <p class="has-text-centered mt-4 is-size-7">
                                <a href="index.php">Déjà inscrit ? Connectez-vous.</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>