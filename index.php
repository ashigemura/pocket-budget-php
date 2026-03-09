<?php
include_once('./dbconnect.php');

// SQL実行
$sql = "SELECT * FROM t_pocketbudget ORDER BY date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// 全データの取得
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 合計金額の計算
$totalIncome = 0;
$totalSpending = 0;
foreach ($records as $record) {
    if ($record['type'] == 0) $totalIncome += $record['amount'];
    if ($record['type'] == 1) $totalSpending += $record['amount'];
}
$balance = $totalIncome - $totalSpending;

// 共通ヘッダー
include_once('./includes/header.php'); 
?>

<?php if (isset($_GET['message'])): ?>
  <div class="alert alert-info alert-dismissible fade show" role="alert">
    <?php
            if ($_GET['message'] === 'deleted') echo 'データを削除しました。';
            if ($_GET['message'] === 'added')   echo 'データを登録しました。';
            if ($_GET['message'] === 'updated') echo 'データを更新しました。'; // これを追加
        ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <div class="small font-weight-bold text-primary text-uppercase mb-1">今月の残高</div>
                    <div class="h4 mb-0 font-weight-bold">¥ <?php echo number_format($balance); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <div class="small font-weight-bold text-success text-uppercase mb-1">総収入</div>
                    <div class="h4 mb-0 font-weight-bold text-success">+ ¥ <?php echo number_format($totalIncome); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <div class="small font-weight-bold text-danger text-uppercase mb-1">総支出</div>
                    <div class="h4 mb-0 font-weight-bold text-danger">- ¥ <?php echo number_format($totalSpending); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-secondary">最近の履歴</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>日付</th>
                            <th>項目</th>
                            <th class="text-right">収入</th>
                            <th class="text-right">支出</th>
                            <th class="text-center">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                        <tr>
                            <td class="align-middle"><?php echo htmlspecialchars($record['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="align-middle font-weight-bold"><?php echo htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="align-middle text-right text-primary">
                                <?php echo $record['type'] == 0 ? '¥' . number_format($record['amount']) : ''; ?>
                            </td>
                            <td class="align-middle text-right text-danger">
                                <?php echo $record['type'] == 1 ? '¥' . number_format($record['amount']) : ''; ?>
                            </td>
                            <td class="align-middle text-center">
                                <a href="./editForm.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-outline-success mr-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="./delete.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('本当に削除しますか？')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php 
// 共通フッター
include_once('./includes/footer.php'); 
?>