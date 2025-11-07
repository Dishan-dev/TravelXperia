<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Ruffieyo</title>
    <link rel="stylesheet" href="../assets/css/landing.css">
</head>
<body>
    <?php require_once __DIR__ . '/../config/header.php'; ?>

    <main class="flex flex-col items-center justify-center min-h-screen">
        <section class="slider">
            <div class="slider-content">
                <h1>Welcome to Ruffieyo</h1>
                <p>Your go-to resource for innovative ideas and insights.</p>
                <a href="landing.php" class="btn-visit-blog">Visit Our Blog</a>
            </div>
        </section>

        <section class="contact-info">
            <h2>Contact Us</h2>
            <p>If you have any questions, feel free to reach out!</p>
            <form action="#" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>
                
                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>

    <?php require_once __DIR__ . '/../config/footer.php'; ?>
    <script src="../assets/js/slider.js"></script>
</body>
</html>