<?php
session_start();
require_once 'includes/db.php';
$pdo = Db::getConnection();
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM zakaz WHERE user_id = ? ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$requests= $stmt->fetchAll();
include "templates/header.php"
?>



<?php
    include "templates/footer.php";
?>