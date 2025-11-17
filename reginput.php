<?php
//koneksi database
include 'koneksi.php';

//menangkap data yang di kirim dari form
$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

//menginput data ke database
mysqli_query($koneksi,"insert into userdata(fullname,username,password,email) values('$fullname','$username','$password','$email');");

//mengalihkan halaman kembali ke index.php
header("location: homepage.php");
?>