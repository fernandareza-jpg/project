<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Register</title>
    <!-- link css -->
    <link rel="stylesheet" href="../css/register.css">
    <!-- link bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="login-container">
        <div class="card">
            <div class="hero">
                <h3>sign up</h3>
                <p>create an account</p>
            </div>
            <?php
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 'empty') {
                    echo "<p class='error'>All fields are require.</p>";
                } elseif ($_GET['error'] == 'exists') {
                    echo "<p class='error'>Username or Email already exists.</p>";
                } elseif ($_GET['error'] == 'failed') {
                    echo "<p class='error'>Registration failed. Try again</p>";
                }
            }
            ?>
            <form action="../process/register_process.php" method="POST">
                <input type="text" name="name" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
                <span>have an account?<a href="form_login.php"> sign in</a></span>
            </form>
        </div>
    </div>
</body>

</html>
