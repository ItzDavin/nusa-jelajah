<?php
require_once __DIR__ . "/../config/database.php";

function getCategories()
{
  global $pdo;

  $query = "select * from tb_kategori order by id_kategori";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchAll();
}

function countCategories()
{
  global $pdo;

  $query = "select count(id_kategori) from tb_kategori";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchColumn();
}

function isCategoryExists($id)
{
  global $pdo;

  $query = "select count(id_kategori) from tb_kategori where id_kategori = :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($id)]);

  return $stmt->fetchColumn() > 0;
}
