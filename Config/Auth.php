<?php
include_once "db.php";

$authentication = isset($_SESSION['authentication']['true']);

if (isset($_SESSION['logged']['true']) && $_SESSION['logged']['true'] === true) {
    //dito nilagyan ko ng sample redirect page kayo na ang mag palit ito ay pag nakalogin ng maayos
    header("Location: ../View/dashboard.php");
    exit();
}else {
    // dito nilagyan ko ng sample redirect  pag inaccess ng di nala login kayo na ang mag palit
    header("Location: ../View/login.php");
    exit();
}


