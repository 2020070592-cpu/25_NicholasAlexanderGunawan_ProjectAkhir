<?php
include 'koneksi.php';

// Fetch playlist data
$query = mysqli_query($koneksi, "SELECT * FROM playlist ORDER BY songid ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Playlist</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: white;
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #1c1c1c;
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
        }

        table, th, td {
            border: 1px solid #333;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #222;
        }

        input[type="text"] {
            width: 90%;
            padding: 8px;
            border-radius: 5px;
            border: none;
            outline: none;
        }

        button {
            padding: 10px 20px;
            background: #ff0066;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 15px;
        }

        button:hover {
            background: #ff3380;
        }

        .form-box {
            width: 80%;
            margin: 30px auto;
            padding: 20px;
            background: #1c1c1c;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
        }
        .back-floating {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 18px;
            background: rgba(0,0,0,0.7);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            backdrop-filter: blur(5px);
            transition: 0.2s;
        }

        .back-floating:hover {
            background: rgba(0,0,0,0.9);
        }

    </style>
</head>

<body>
<a href="homepage.php" class="back-floating">← Back</a>


<h2>Your Playlist</h2>

<!-- Playlist Table -->
<table>
    <tr>
        <th>Song ID</th>
        <th>Song Name</th>
        <th>Artist</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td><?= $row['songid'] ?></td>
        <td><?= $row['songname'] ?></td>
        <td><?= $row['artist'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- Input Form -->
<div class="form-box">
    <h3>Add a Song to Your Playlist</h3>

    <form action="playlist_input.php" method="POST">
        <input type="text" name="songname" placeholder="Song Name" required><br><br>
        <input type="text" name="artist" placeholder="Artist" required><br><br>

        <button type="submit">Add Song</button>
    </form>
</div>


</body>
</html>