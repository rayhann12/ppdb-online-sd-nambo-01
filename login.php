<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($conn,"SELECT * FROM admin 
WHERE username='$username' AND password='$password'");

$cek = mysqli_num_rows($data);

if($cek > 0){

$_SESSION['login'] = true;
$_SESSION['username'] = $username;

header("location:admin/dashboard.php");
exit;

}else{

echo "<script>alert('Username atau Password salah');</script>";

}

}
?>

<?php include "template/header.php"; ?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">Login Admin</h3>

<form method="post">

<input 
type="text" 
name="username" 
class="form-control mb-3" 
placeholder="Username"
required
>

<input 
type="password" 
name="password" 
class="form-control mb-3" 
placeholder="Password"
required
>

<button name="login" class="btn btn-success w-100">
Login
</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include "template/footer.php"; ?>