<?php

include_once('./dbconnect.php');

// 直接アクセス（GET）されたらリダイレクトする
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ./index.php');
  exit();
}

// データの受け取り（未入力なら空文字を入れる）
$date   = $_POST['date'] ?? '';
$title  = $_POST['title'] ?? '';
$amount = $_POST['amount'] ?? '';
$type   = $_POST['type'] ?? '';

// バリデーション（空なら戻す）
if (empty($title) || empty($amount) || empty($date)) {
  header('Location: ./createForm.php?error=1');
  exit();
}

try {
  // 追加処理
  $sql = "INSERT INTO t_pocketbudget(title, type, amount, date, created_at, updated_at)
          VALUES (:title, :type, :amount, :date, now(), now())";

  $stmt = $pdo->prepare($sql);

  $stmt->bindValue(':title', $title,  PDO::PARAM_STR);
  $stmt->bindValue(':type',  (int)$type,   PDO::PARAM_INT);
  $stmt->bindValue(':amount', (int)$amount, PDO::PARAM_INT);
  $stmt->bindValue(':date',  $date,   PDO::PARAM_STR);

  $stmt->execute();

  header('Location: ./index.php');
  exit();

} catch (PDOException $e) {
  error_log($e->getMessage());
  exit('登録中にエラーが発生しました。');
}