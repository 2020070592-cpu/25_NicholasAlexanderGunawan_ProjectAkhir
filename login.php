<?php
session_start();
include 'koneksi.php';

if (isset($_POST['Login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch user from database
    $query = mysqli_query($koneksi, 
        "SELECT * FROM userdata WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) === 1) {
        $_SESSION['username'] = $username;
        header("Location: homepage.php");
        exit;
    } else {
        $error = "Incorrect username or password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - 39 Music</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 28px;
            font-weight: 700;
        }

        fieldset {
            border: 2px solid #333;
            border-radius: 8px;
            padding: 20px;
        }

        table {
            width: 100%;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #888;
            border-radius: 5px;
            outline: none;
        }

        input:focus {
            border-color: #333;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #555;
        }

        .home-btn {
            background: #777;
            margin-bottom: 10px;
        }

        .home-btn:hover {
            background: #555;
        }

        p {
            margin-top: 15px;
            color: #444;
        }

        p a {
            color: #333;
            font-weight: bold;
            margin-left: 5px;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>

</head>
<body>

    <div class="container">
        <h2>Login</h2>
        <fieldset>
            <form method="POST" action="homepage.php">
                <table>
                    <tr>
                        <td><label for="username">Enter Username:</label></td>
                        <td>:</td>
                        <td><input type="text" name="username" placeholder="username"></td>
                    </tr>

                    <tr>
                        <td><label for="password">Enter Password:</label></td>
                        <td>:</td>
                        <td><input type="password" name="password" placeholder="password"></td>
                    </tr>

                    <!-- Return to Homepage Button -->
                    <tr>
                        <td colspan="3" style="text-align:center; padding-top:10px;">
                            <a href="homepage.php">
                                <button type="button" class="home-btn">Return to Homepage</button>
                            </a>
                        </td>
                    </tr>

                    <!-- Login Button -->
                    <tr>
                        <td colspan="3" style="text-align:center; padding-top:10px;">
                            <button type="submit" name="Login">LOGIN</button>
                            <p>Haven't got an account? <a href="register.php">Register</a></p>
                        </td>
                    </tr>

                </table>
            </form>
        </fieldset>
    </div>

</body>
</html>
