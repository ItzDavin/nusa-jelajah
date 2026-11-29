<?php
require_once __DIR__ . "/../config/database.php";

function getPackages($page = 1, $perPage = 5)
{
  global $pdo;

  $offset = ($page - 1) * $perPage;

  $query = "select * from tb_paket
            order by id_paket desc
            limit :limit offset :offset";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll();
}

function countPackages()
{
  global $pdo;

  $query = "select count(id_paket) from tb_paket";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchColumn();
}

function getPackage($id)
{
  global $pdo;

  $query = "select * from tb_paket where id_paket = :id";
  $stmt = $pdo->prepare($query);
  $stmt->execute(['id' => intval($id)]);

  $package = $stmt->fetch();
  if (!$package) {
    header("Location: /pages/admins/packages.php");
    exit;
  }

  return $package;
}

/* ---------- Dipakai halaman user ---------- */

function getPackageList()
{
  global $pdo;

  $query = "select * from tb_paket order by id_paket";
  $stmt = $pdo->prepare($query);
  $stmt->execute();

  return $stmt->fetchAll();
}

// Paket yang cocok dengan kategori destinasi, ditambah paket umum (Keluarga & Petualangan)
function getRelatedPackages($categoryName, $limit = 3)
{
  global $pdo;

  $query = "select * from tb_paket
            where kategori_paket = :kategori1
               or kategori_paket in ('Keluarga', 'Petualangan')
            order by (kategori_paket = :kategori2) desc, harga
            limit :limit";
  $stmt = $pdo->prepare($query);
  $stmt->bindValue(':kategori1', $categoryName);
  $stmt->bindValue(':kategori2', $categoryName);
  $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
  $stmt->execute();

  return $stmt->fetchAll();
}
