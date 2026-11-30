<?php
require_once 'config.php';
require_once 'helpers.php';

class Database {
    private static $pdo = null;
    
    public static function getInstance() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8";
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Gabim në lidhjen me bazën e të dhënave: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}

// Funksioni për ekzekutimin e query-ve
function db_query(string $sql, array $params = []) {
    $pdo = Database::getInstance();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Funksioni për marrjen e një rreshti
function db_fetch(string $sql, array $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetch();
}

// Funksioni për marrjen e të gjitha rreshtave
function db_fetch_all(string $sql, array $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetchAll();
}

// Funksioni për marrjen e ID-së së fundit të insertuar
function db_last_insert_id() {
    $pdo = Database::getInstance();
    return $pdo->lastInsertId();
}