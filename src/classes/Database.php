<?php
class Database {
    public static function conn(): PDO {
        static $c = null;
        if (!$c) {
            $c = new PDO('mysql:host=localhost;dbname=db_spk_guru;charset=utf8mb4', 'root', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        }
        return $c;
    }
}
