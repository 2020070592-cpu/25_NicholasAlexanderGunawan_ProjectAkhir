<?php
include 'koneksi.php';

$songname = $_POST['songname'];
$artist = $_POST['artist'];

// Insert into table
mysqli_query($koneksi, "INSERT INTO playlist (songname, artist) VALUES ('$songname', '$artist')");

// Redirect back
header("Location: playlist.php");
?>
