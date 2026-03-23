<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/BanTrangSuc/configs/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lab Thực Hành & Đồ Án</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Roboto", sans-serif; }
    body { background-color: #f8f9fc; }

    /* Header & Sidebar giữ nguyên */
    .header-admin {
      width: 100%; height: 75px; background: #4B6382; color: white;
      display: flex; justify-content: space-between; align-items: center;
      padding: 0 25px; position: fixed; top: 0; left: 0; z-index: 100;
    }
    .header-admin h2 { font-size: 35px; font-weight: 700; }
    .main-admin {
      width: 230px; background: #30445c; height: 100vh; padding-top: 120px;
      position: fixed; top: 0; left: 0; color: white;
    }
    .main-admin ul li a {
      display: block; padding: 12px 20px; color: #dce3ee; font-size: 21px; text-decoration: none;
    }
    .main-admin ul li a i { margin-right: 12px; }

    /* Content */
    .content {
      margin-left: 230px; padding: 50px;
      min-height: 100vh;
    }

    .tab-buttons {
      display: flex; justify-content: center; gap: 25px; margin-bottom: 50px;
    }
    .tab-btn {
      padding: 14px 40px; font-size: 21px; font-weight: 600;
      border-radius: 50px; border: none; background: #e9ecef; color: #495057;
      transition: all 0.3s; cursor: pointer;
    }
    .tab-btn.active, .tab-btn:hover {
      background: #4B6382; color: white;
      box-shadow: 0 6px 20px rgba(75,99,130,0.4);
    }

    .lab-title {
      font-size: 40px; font-weight: 700; text-align: center;
      margin-bottom: 50px; color: #2c3e50;
    }

    .lab-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
      gap: 22px;
      max-width: 1000px;
      margin: 0 auto;
    }

    .lab-item {
      background: white;
      border-radius: 16px;
      padding: 20px 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.07);
      display: flex;
      align-items: center;
      font-size: 19px;
      font-weight: 500;
      color: #007bff;
      transition: all 0.3s;
      cursor: pointer;
      text-decoration: none !important;
    }

    .lab-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      color: #0056b3;
    }

    .lab-item i {
      margin-right: 16px;
      font-size: 24px;
      min-width: 32px;
    }
  </style>
</head>
<body>

  <!-- CONTENT -->
  <div class="content">

    <div class="tab-buttons">
      <button class="tab-btn active" onclick="showLab()">Lab Thực Hành</button>
      <button class="tab-btn" onclick="window.location.href='<?php echo _HOST_URL; ?>/landingpage'">Đồ Án Bán Trang Sức</button>
    </div>
    <!-- Danh sách các bài tập -->
    <div id="lab-content">
      <h2 class="lab-title">Bài Tập Tuần 2</h2>
      <div class="lab-grid">
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_1a.html" class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_1a</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_1b.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_1b</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_2.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_2</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_3.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_3</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_4.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_4</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_5.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_5</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_5a.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_5a</a>
         <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/lab2_6.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab2_6</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_1.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_1</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_2.php"  class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_2</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_3.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_3</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_4.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_4</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_5.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_5</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_6.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_6</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_6b.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_6b</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_7.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_7</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_7b.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_7b</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/4_9.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab4_9</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/5_1.php"  class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab5_1</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/5_2.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab5_2</a>
        <a href="<?php echo _HOST_URL;  ?>/app/Views/baitaptuan2/5_3.php"   class="lab-item"><i class="fa-solid fa-file-archive"></i> Lab5_3</a>
      </div>
    </div>

  </div>

  <script>
    function showLab() {
      // Khi bấm lại vào Lab thì chỉ cần giữ active button
       window.location.href = "<?php echo _HOST_URL;  ?>/app/Views/main/dashboard.php"; 
    }
    function goToWebsite() {
      window.location.href = "landingpage";   
    }
    </script>
</body>
</html>