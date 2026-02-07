<?php
require_once 'includes/db.php';
$pdo = Db::getConnection();
$message = "";
$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $login = $_POST["login"];
    $password = $_POST["password"];
    $fio = $_POST["fio"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $sql = "SELECT id FROM users WHERE login = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$login]);
    if ($stmt->fetch()){
        $message = "Логин занят";
    }
    elseif (strlen($password) < 8){
        $message = "Пароль меньше 8 символов";
    }
    elseif (!preg_match('/^[А-Яа-яЕё\s]+$/u', $fio)) {
        $message = "ФИО должно включать только символы кириллицы и пробелы";
    }
    elseif (!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $phone)) {
        $message = "формат номера: +7(XXX)-XXX-XX-XX";
    }
    else {
        $sql = "INSERT INTO `users` (`login`, `password`, `fio`, `phone`, `email`) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->execute([$login, $password_hash, $fio, $phone, $email]);
        $message = "Пользователь создан";
    }
}
include "templates/header.php"
?>
<h1>Страница в разработке</h1>
<?php
    include "templates/footer.php"
?>