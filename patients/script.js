jquery(document).ready(function() {
    $(document).ready(function(){
        $("#send").click(function() {
            var message = $("#message").val();
            if (message.trim() !== "") {
                sendMessage(message);
            }
        });
    
        function sendMessage(message) {
            $.ajax({
                type: "POST",
                url: "send_message.php", // Your PHP script to handle messages
                data: { message: message },
                success: function(response) {
                    $("#chat-output").append("<p>" + response + "</p>"); 
                    $("#message").val(""); 
                }
            });
        }
    
        // Function to load messages (you'll need to implement this)
        // function loadMessages() {
        //     $.ajax({
        //         url: "getmessage.php",
        //         dataType:"json",
        //         success: function()
        // })
    
        // Load messages initially and then periodically
        loadMessages();
        setInterval(loadMessages, 3000); 
    });
});