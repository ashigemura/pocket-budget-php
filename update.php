<?php
include_once('./dbconnect.php');

// POST以外（直接アクセスなど）を弾く
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ./index.php');
  exit();
}

// データの受け取り
$id     = $_POST['id'] ?? null;
$date   = $_POST['date'] ?? '';
$title  = $_POST['title'] ?? '';
$amount = $_POST['amount'] ?? '';
$type   = $_POST['type'] ?? '';

// バリデーションチェック
if (!$id || empty($title) || empty($amount) || empty($date)) {
  header('Location: ./index.php');
  exit();
}

try {
  // 修正処理
  $sql = "UPDATE t_pocketbudget 
    SET title = :title, type = :type, amount = :amount, date = :date, updated_at = now() 
    WHERE id = :id";

  $stmt = $pdo->prepare($sql);

  // 値をバインド
  $stmt->bindValue(':title',  $title,       PDO::PARAM_STR);
  $stmt->bindValue(':type',   (int)$type,   PDO::PARAM_INT);
  $stmt->bindValue(':amount', (int)$amount, PDO::PARAM_INT);
  $stmt->bindValue(':date',   $date,        PDO::PARAM_STR);
  $stmt->bindValue(':id',     (int)$id,     PDO::PARAM_INT);

  // 実行
  $stmt->execute();

  // 成功したら一覧へ
  header('Location: ./index.php?message=updated');
  exit();

} catch (PDOException $e) {
  error_log($e->getMessage());
  exit('更新中にエラーが発生しました。');
}