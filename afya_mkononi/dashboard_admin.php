<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>
<h1>Karibu Admin, <?php echo $_SESSION['username']; ?></h1>
<p>Hapa unaweza kusimamia watumiaji na huduma za mfumo.</p>
<a href="logout.php">Toka</a>
