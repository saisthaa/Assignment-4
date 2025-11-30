<hr>
<h3>Feedback Form</h3>
<form method="POST">
Name: <input type="text" name="name"><br><br>
Rating (1–5): <input type="number" name="rating" min="1" max="5"><br><br>
Comment:<br>
<textarea name="comment"></textarea><br><br>
<button type="submit">Submit</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    echo "<h3>Feedback Received</h3>";
    echo "Name: " . $_POST['name'] . "<br>";
    echo "Rating: " . $_POST['rating'] . "<br>";
    echo "Comment: " . $_POST['comment'] . "<br><br>";
    echo "<h3>Client Information</h3>";
    echo "IP Address: " . $_SERVER['REMOTE_ADDR'] . "<br>";
    echo "Browser/OS: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
    echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
}
?>
</body>
</html>