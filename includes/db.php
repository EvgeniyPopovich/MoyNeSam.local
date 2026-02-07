<?php
class Db {
    private static $pdo = null;
    public static function getConnection() {
        if (self::$pdo === null) {
            $host = "MySQL-8.4";
            $dbname = "mns_db";
            $user = "root";
            $pass = "";
            $dns = "mysql:host=$host;dbname=$dbname;charset=utf8";
            self::$pdo = new PDO($dns, $user, $pass);
        }
        return self::$pdo;
    }
}
?>