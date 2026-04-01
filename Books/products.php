<?php
include 'config.php'; // ربط قاعدة البيانات
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الكتب</title>
  <!-- ربط Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar ثابتة -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">مكتبتي</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="products.php">الكتب</a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php">العربة</a></li>
          <li class="nav-item"><a class="nav-link" href="checkout.php">الدفع</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- محتوى الصفحة -->
  <div class="container mt-5 pt-5">
    <h1 class="text-center mb-4 text-primary">📚 قائمة الكتب</h1>
    <div class="row g-4">
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <img src="images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?php echo $row['title']; ?></h5>
              <p class="card-text text-muted">المؤلف: <?php echo $row['author']; ?></p>
              <p class="card-text fw-bold text-success"><?php echo $row['price']; ?> جنيه</p>
              <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-primary">أضف للعربة</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

</body>
</html>
