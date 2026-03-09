<?php
  // 共通ヘッダー
  include_once('./includes/header.php'); 
?>

<main class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body p-5">
          <h2 class="h4 mb-4 text-center">
            <i class="fas fa-plus-circle mr-2 text-primary"></i>新規収支の追加
          </h2>

          <form action="./create.php" method="POST">
            <div class="form-group">
              <label class="font-weight-bold">日付</label>
              <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
              <label class="font-weight-bold">タイトル</label>
              <input type="text" class="form-control" name="title" placeholder="（例）ランチ代" required>
            </div>

            <div class="form-group">
              <label class="font-weight-bold">金額</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">¥</span>
                </div>
                <input type="number" class="form-control" name="amount" placeholder="0" required>
              </div>
            </div>

            <div class="form-group">
              <label class="font-weight-bold d-block">収支種別</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="type" id="income" value="0">
                  <label class="form-check-label" for="income">収入</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="type" id="spending" value="1" checked>
                  <label class="form-check-label" for="spending">支出</label>
                </div>
            </div>

            <div class="mt-5">
              <button type="submit" class="btn btn-primary btn-lg btn-block shadow-sm">
                <i class="fas fa-save mr-2"></i>追加する
              </button>
              <a href="index.php" class="btn btn-link btn-block text-muted mt-2">
                <i class="fas fa-arrow-left mr-1"></i>一覧へ戻る
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<?php 
  // 共通フッター
  include_once('./includes/footer.php'); 
?>