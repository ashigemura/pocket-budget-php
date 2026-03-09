<?php

include_once('./dbconnect.php');

// URLからIDを取得
$id = $_GET['id'] ?? null;

// IDがなければ一覧へ戻す
if (!$id) {
    header('Location: ./index.php');
    exit();
}

try {
    // IDで検索
    $sql = "SELECT * FROM t_pocketbudget WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();

    // データの取り出し
    $record = $stmt->fetch();

    // 指定したIDがなければ戻す
    if (!$record) {
        header('Location: ./index.php');
        exit();
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('データ取得エラーが発生しました。');
}

include_once('./includes/header.php');
?>

<main class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">収支の編集</h5>
            <form action="./update.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $record['id']; ?>">

                <div class="form-group">
                    <label>日付</label>
                    <input type="date" class="form-control" name="date" 
                           value="<?php echo htmlspecialchars($record['date'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label>項目</label>
                    <input type="text" class="form-control" name="title" 
                           value="<?php echo htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="form-group">
                    <label for="amount">金額</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">¥</span>
                        </div>
                        <input type="number" class="form-control" id="amount" name="amount" 
                               value="<?php echo htmlspecialchars($record['amount'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="d-block">収支種別</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" id="income" value="0" 
                               <?php echo $record['type'] == 0 ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="income">収入</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" id="spending" value="1" 
                               <?php echo $record['type'] == 1 ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="spending">支出</label>
                    </div>
                </div>

<div class="mt-5">
    <button type="submit" class="btn btn-success btn-lg btn-block shadow-sm">
        <i class="fas fa-check-circle mr-2"></i>更新する
    </button>
    <a href="index.php" class="btn btn-link btn-block text-muted mt-2">
        <i class="fas fa-arrow-left mr-1"></i>一覧へ戻る
    </a>
</div>
            </form>
        </div>
    </div>
</main>