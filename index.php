<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Guestbook</title>
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>

    <div class="container">
        <h1>Guestbook</h1>
        <form id="guestbook-form">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit">Sign Guestbook</button>
        </form>

        <div id="guestbook-entries">
            <!-- Entries will be loaded here via AJAX -->
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
