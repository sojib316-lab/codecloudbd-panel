<?php
$TAB = "DASHBOARD";
include $_SERVER["DOCUMENT_ROOT"] . "/inc/main.php";
render_page($user, $TAB, "dashboard");
$_SESSION["back"] = $_SERVER["REQUEST_URI"];
