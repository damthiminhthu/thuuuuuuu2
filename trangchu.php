<?php
// Danh sách tuần và bài học
$weeks = [
    "Tuần 1" => [
        ["title" => "Bài 1", "desc" => "Mở bài số 1", "link" => "bai1.php", "icon" => "1"],
        ["title" => "Bài 2", "desc" => "Mở bài số 2", "link" => "bai2.php", "icon" => "2"],
        ["title" => "Bài 3", "desc" => "Mở bài số 3", "link" => "bai3.php", "icon" => "3"],
        ["title" => "Bài 4", "desc" => "Mở bài số 4", "link" => "bai4.php", "icon" => "4"]
    ],
    "Tuần 2" => [
        ["title" => "Bài 1", "desc" => "Mở bài số 1", "link" => "bai1-buoi2.php", "icon" => "1"],
        ["title" => "Bài 2", "desc" => "Mở bài số 2", "link" => "bai2-buoi2.php", "icon" => "2"]
    ],
    "Tuần 3" => []
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>💗 Study with Mthu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="portal.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-KxQ4QpC5iJ9mBzq5bo7SvX8wq1k5TqH+2gI3B1mGv4XW2i1xJr+zF6m2zJX8WQ9m8v5v4JbS3G7KZl0U5O9F8g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <meta name="description" content="Cổng bài tập gọn gàng, nữ tính – click để xem từng bài." />
</head>
<body>
  <div class="bg-decor"></div>
  <header class="site-header">
    <div class="brand">
      <span class="logo">✿</span>
      <div class="brand-text">
        <h1>Study Portal</h1>
        <p>Bài tập</p>
      </div>
    </div>
    <nav class="top-actions">
      <a class="btn" href="trangchu.php"><i class="fa-solid fa-house"></i> Trang chủ PHP</a>
      <a class="btn outline" href="style.css" target="_blank"><i class="fa-solid fa-file-code"></i> style.css</a>
    </nav>
  </header>

  <main class="wrapper">
    <section class="intro card glass">
      <h2><i class="fa-solid fa-heart"></i> Danh mục bài theo tuần</h2>
      <p>Chọn tuần bên dưới để xem các bài học tương ứng.</p>
    </section>

    <?php foreach($weeks as $weekName => $lessons): ?>
      <section class="week card glass">
        <h2><?php echo $weekName; ?></h2>
        <div class="grid">
          <?php if(!empty($lessons)): ?>
            <?php foreach($lessons as $lesson): ?>
              <a class="tile card glow" href="<?php echo $lesson['link']; ?>">
                <div class="tile-icon"><i class="fa-solid fa-<?php echo $lesson['icon']; ?>"></i></div>
                <h3><?php echo $lesson['title']; ?></h3>
                <p><?php echo $lesson['desc']; ?></p>
              </a>
            <?php endforeach; ?>
          <?php else: ?>
            <p>Chưa có bài học. Thêm sau.</p>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>

  </main>

  <footer class="site-footer">
    <p> 💗 .</p>
  </footer>
</body>
</html>
