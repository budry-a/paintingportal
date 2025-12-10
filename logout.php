<?php
session_start();
include("includes/config.php");
$_SESSION['login']=="";
date_default_timezone_set('America/New_York');
// Write code for log out from the session
if (isset($_SESSION['login'])) {
    $now = new DateTime();
    $logoutTime = $now->format('Y-m-d H:i:s');
    $status=1;
    $email = $_SESSION['login'];
    $sqlQuery = "UPDATE userlog SET logout='$logoutTime', status='$status' WHERE userEmail = '$email' ORDER BY id DESC LIMIT 1";
    $result = $pdo->query($sqlQuery);
    $_SESSION = array();
    setcookie(session_name(),'',0,'/');
    session_destroy(); 
    header("Location: index.php");
    exit;
}
?>
<script language="javascript">
document.location="index.php";
</script>
