<?php

include_once('./dbconnect.php');

$id = $_GET['id'] ?? null;

if (!$id) {
    // IDがない場合は一覧へ戻す
    header('Location: ./index.php');
    exit();
}

try {
    // 削除処理
    $sql = "DELETE FROM t_pocketbudget WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();

    // 成功したら一覧画面へリダイレクト
    header('Location: ./index.php?message=deleted');
    exit();

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('削除中にエラーが発生しました。');
}