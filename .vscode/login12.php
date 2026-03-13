<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login UI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- LOGIN FORM -->
    <div class="login-box active" id="login-form">
        <h2>Welcome Back</h2>
        <p class="subtitle">Please login to your account</p>

        <form action="login_register.php" method="post">
            <input type="hidden" name="action" value="login">

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Login</button>

            <div class="links">
                <a href="#">Forgot Password?</a> |
                <a href="#" onclick="showForm('create-form'); return false;">Create Account</a>
            </div>
        </form>
    </div>

    <!-- REGISTER FORM -->
    <div class="login-box" id="create-form">
        <h2>Create Account</h2>
        <p class="subtitle">Fill in the details to register</p>

        <form action="login_register.php" method="post">
            <input type="hidden" name="action" value="register">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="fullname" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn">Register</button>

            <div class="links">
                <p>
                    Already have an account?
                    <a href="#" onclick="showForm('login-form'); return false;">Login</a>
                </p>
            </div>
        </form>
    </div>

    <script src="project.js"></script>
</body>
</html>
