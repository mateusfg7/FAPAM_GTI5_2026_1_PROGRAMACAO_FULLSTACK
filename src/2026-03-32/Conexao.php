<?php

class Conexao
{
  private static $host = "mariadb";
  private static $db_name = "fullstackdb";
  private static $user = "root";
  private static $pass = "rootpass";

  private static $pdo;

  public static function getConnection()
  {
    if (!isset(self::$pdo)) {
      try {
        // "mysql:host=$host;dbname=$db_name"
        self::$pdo = new PDO(
          "mysql:host=" . self::$host . ";dbname=" . self::$db_name,
          self::$user,
          self::$pass
        );
      } catch (PDOException $e) {
        die("Erro de conexão: " . $e->getMessage());
      }
    }

    return self::$pdo;
  }
}
