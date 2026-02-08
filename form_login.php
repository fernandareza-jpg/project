<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <!-- link css -->
    <link rel="stylesheet" href="../css/login.css">
    <!-- link icon bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="login-container">
        <div class="card">
            <div class="hero">
                <h3>sign in</h3>
                <p>login to your account</p>
            </div>
            <?php
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 'empty') {
                    echo "<p class='error'>All fields are require.</p>";
                } elseif ($_GET['error'] == 'notfound') {
                    echo "<p class='error'>email not found.</p>";
                } elseif ($_GET['error'] == 'wrongpass') {
                    echo "<p class='error'>Incorrect Password";
                }
            }
            ?>
            <form action="../process/login_process.php" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
                <span>don't have an account?<a href="form_register.php"> sign up</a></span>
            </form>
        </div>
    </div>
</body>

</html>
