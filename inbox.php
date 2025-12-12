<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boîte de réception</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav class="navbar has-shadow is-white" role="navigation" aria-label="main navigation">
        <div class="container">
            <div class="navbar-brand">
                <div class="navbar-item has-text-weight-bold has-text-primary is-size-4">
                    WebMessage
                </div>
            </div>
            <div class="navbar-menu is-active" style="box-shadow:none;"> 
                <div class="navbar-end">
                    <div class="navbar-item">
                        <span class="is-size-7 mr-3">Connecté en tant que:</span>
                        <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    </div>
                    <div class="navbar-item">
                        <div class="buttons">
                            <a href="compose.php" class="button is-primary is-small">
                                <strong>Nouveau Message</strong>
                            </a>
                            <a href="logout.php" class="button is-light is-small">
                                Déconnexion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-10">
                    <div class="level">
                        <div class="level-left">
                            <h2 class="title is-3">Boîte de réception</h2>
                        </div>
                    </div>
                    
                    <div class="box p-0" style="overflow: hidden;">
                        <div id="message-list-container">
                             <div class="p-5 has-text-centered has-text-grey">Chargement...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal" id="message-modal">
      <div class="modal-background"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title" id="modal-topic">Sujet</p>
          <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
          <div class="content">
            <div class="tags has-addons mb-4">
                <span class="tag">De</span>
                <span class="tag is-primary" id="modal-sender"></span>
            </div>
            <p class="is-size-7 has-text-grey mb-4">Reçu le: <span id="modal-date"></span></p>
            <hr>
            <div id="modal-content" style="white-space: pre-wrap;"></div>
          </div>
        </section>
      </div>
    </div>

    <script>
    $(document).ready(function() {
        function loadMessages() {
            $.ajax({
                url: 'api_get_messages.php',
                method: 'GET',
                success: function(data) {
                    $('#message-list-container').html(data);
                }
            });
        }

        loadMessages();
        setInterval(loadMessages, 30000);

        $(document).on('click', '.message-row', function() {
            var sender = $(this).data('sender');
            var topic = $(this).data('topic');
            var content = $(this).data('content');
            var date = $(this).data('date');

            $('#modal-sender').text(sender);
            $('#modal-topic').text(topic);
            $('#modal-content').html(content);
            $('#modal-date').text(date);

            $('#message-modal').addClass('is-active');
        });

        $('.modal-background, .delete').click(function() {
            $('#message-modal').removeClass('is-active');
        });
    });
    </script>
</body>
</html>