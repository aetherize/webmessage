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