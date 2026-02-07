<?php
session_start();
require_once 'includes/db.php';
$pdo = Db::getConnection();
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM zakaz WHERE user_id = ? ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$requests= $stmt->fetchAll();
?>
<div class="container mt-5 mb-5" style="height: 50vh;">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1>Мои заказы</h1>
        <a class="btn btn-primary" href="newzakaz.php">Создать заказ</a>
    </div>
    <?php if(empty($requests)): ?>
        <p class="text-center">У вас небыло заказов</p>
    <?php endif; ?>
    <?php foreach ($requests as $row): ?>

</div>
<?php
    include "templates/footer.php";
?>