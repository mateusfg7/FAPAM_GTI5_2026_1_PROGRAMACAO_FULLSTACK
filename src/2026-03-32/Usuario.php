<?php

require_once "Conexao.php";

class Usuario
{
  private $conexao;

  public function __construct()
  {
    $this->conexao = Conexao::getConnection();
  }

  public function listarTodos()
  {
    $sql = "SELECT * FROM usuarios ORDER BY nome ASC";
    $stmt = $this->conexao->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function cadastrar($nome, $email)
  {
    $sql = "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)";

    $stmt = $this->conexao->prepare($sql);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":email", $email);

    return $stmt->execute();
  }
}
