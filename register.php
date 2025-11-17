<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - 39 Music</title>

    <style>
        /* 39 MUSIC THEME (same style as login) */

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
            width: 380px;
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
        input[type="password"],
        input[type="email"] {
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
        <h2>Register</h2>

        <fieldset>
            <form method="POST" action="reginput.php">
                <table>
                    <tr>
                        <td><label for="fullname">Full Name:</label></td>
                        <td>:</td>
                        <td><input type="text" name="fullname" placeholder="Full name"></td>
                    </tr>

                    <tr>
                        <td><label for="username">Username:</label></td>
                        <td>:</td>
                        <td><input type="text" name="username" placeholder="username"></td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>:</td>
                        <td><input type="password" name="password" placeholder="password"></td>
                    </tr>

                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>:</td>
                        <td><input type="email" name="email" placeholder="email"></td>
                    </tr>

                    <!-- Return Home Button -->
                    <tr>
                        <td colspan="3" style="text-align:center; padding-top:10px;">
                            <a href="homepage.php">
                                <button type="button" class="home-btn">Return to Homepage</button>
                            </a>
                        </td>
                    </tr>

                    <!-- Register Button -->
                    <tr>
                        <td colspan="3" style="text-align:center; padding-top:10px;">
                            <button type="submit" name="Register">REGISTER</button>
                            <p>Already have an account? <a href="login.php">Login</a></p>
                        </td>
                    </tr>

                </table>
            </form>
        </fieldset>
    </div>

</body>
</html>
