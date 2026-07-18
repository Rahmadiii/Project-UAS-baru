<?php

require_once("../config/config.php");

cekSudahLogin();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Smart Event Campus</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <script
        src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/style.css">

</head>

<body class="login-body">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-5 col-md-7">

<div class="card login-card">

<div class="card-body p-5">

<div class="login-logo">

<i class="bi bi-calendar-event-fill"></i>

</div>

<h2 class="text-center fw-bold mt-3">

Smart Event Campus

</h2>

<p class="text-center text-muted">

Administrator Login

</p>

<hr>

<form

action="proses_login.php"

method="POST"

autocomplete="off">

<div class="mb-3">

<label class="form-label">

Username

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-person-fill"></i>

</span>

<input

type="text"

name="username"

class="form-control"

placeholder="Masukkan Username"

required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-lock-fill"></i>

</span>

<input

type="password"

name="password"

class="form-control"

placeholder="Masukkan Password"

required>

</div>

</div>

<div class="d-grid">

<button

type="submit"

name="login"

class="btn btn-primary btn-lg">

<i class="bi bi-box-arrow-in-right"></i>

Masuk

</button>

</div>

</form>

<hr>

<div class="text-center">

<small class="text-muted">

Smart Event Campus

<br>

Version 2.0

</small>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>