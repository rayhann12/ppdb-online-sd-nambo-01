<!DOCTYPE html>
<html>
<head>

<title>PPDB Online</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
PPDB Online SDN NAMBO 01

</a>

<div class="ms-auto">

<?php
$current_page = basename($_SERVER['PHP_SELF']);

if($current_page != "login.php" && $current_page != "form_daftar.php"){
?>




<?php } ?>

</div>

</div>
</nav>