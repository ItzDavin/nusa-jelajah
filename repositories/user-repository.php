<?php
require_once __DIR__ . "/../config/database.php";

function getUsers($page = 1, $perPage = 5)
{
  global $pdo;

  $offset = ($page - 1) * $perPage;

  $query = "select id_user, nama_user, email, role, status
            from tb_user
            order by id_user
            limit :limit offset :offset";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll();
}

function countUsers()
{
  global $pdo;

  $query = "select count(id_user) from tb_user";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchColumn();
}

function getUser($id)
{
  global $pdo;

  $query = "select id_user, nama_user, email, role, status
            from tb_user where id_user = :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($id)]);

  $user = $stmt->fetch();
  if (!$user) {
    header("Location: /pages/admins/users.php");
    exit;
  }

  return $user;
}

function getUserByEmail($email)
{
  global $pdo;

  $query = "select * from tb_user where email = :email";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['email' => $email]);

  return $stmt->fetch();
}

// $ignoreId dipakai saat EDIT agar email milik user itu sendiri tidak dianggap kembar
function isEmailTaken($email, $ignoreId = 0)
{
  global $pdo;

  $query = "select count(id_user) from tb_user
            where email = :email and id_user != :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute([
    'email' => $email,
    'id' => intval($ignoreId)
  ]);

  return $stmt->fetchColumn() > 0;
}
