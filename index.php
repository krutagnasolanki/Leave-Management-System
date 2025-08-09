


<html>
    <head>
        <meta charset="utf-8">
        <title>Login</title>
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
        <link href="style.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <div class="login">
            <h1>student Login Panel</h1>
            <form action = "k1.php" method = "POST">
                <label for="firstname">
                    <i class="fas fa-user"></i>
                </label>
                <input type="text" name=" firstname" placeholder=" firstname" id=" firstname" required>
                <label for="password">
                    <i class="fas fa-lock"></i>
                </label>
                <input type="password" name="password" placeholder="Password" id="password" required>
                <input type="submit" value="Login" hre>
                <table>
                    <tr>
                        <td>
                            <div class="form-footer text-center mt-5">
                            <p class="text-muted"><a href="admin/index.php">Go to admin Panel</a></p>
                        </div>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </body>
</html>