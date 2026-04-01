<?php
session_start();
include 'config.php';

// إضافة كتاب للعربة
if(isset($_GET['add'])) {
  $id = $_GET['add'];
  $_SESSION['cart'][] = $id;
}

// إزالة كتاب معين
if(isset($_GET['remove'])) {
  $id = $_GET['remove'];
  if(($key = array_search($id, $_SESSION['cart'])) !== false) {
    unset($_SESSION['cart'][$key]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // إعادة ترتيب المصفوفة
  }
  header("Location: cart.php");
  exit;
}

// إزالة الأخير
if(isset($_GET['remove_last'])) {
  array_pop($_SESSION['cart']);
  header("Location: cart.php");
  exit;
}

// إزالة الكل
if(isset($_GET['clear_cart'])) {
  unset($_SESSION['cart']);
  header("Location: cart.php");
  exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>العربة</title>
  <!-- ربط Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">مكتبتي</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="products.php">الكتب</a></li>
          <li class="nav-item"><a class="nav-link active" href="cart.php">العربة</a></li>
          <li class="nav-item"><a class="nav-link" href="checkout.php">الدفع</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- محتوى الصفحة -->
  <div class="container mt-5 pt-5">
    <h1 class="text-center mb-4 text-primary">🛒 العربة</h1>

    <?php if(!empty($_SESSION['cart'])) { ?>
      <table class="table table-bordered text-center">
        <thead class="table-dark">
          <tr>
            <th>اسم الكتاب</th>
            <th>المؤلف</th>
            <th>السعر</th>
            <th>إزالة</th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach($_SESSION['cart'] as $book_id) {
            $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$book_id");
            $book = mysqli_fetch_assoc($result);
            echo "<tr>
                    <td>".$book['title']."</td>
                    <td>".$book['author']."</td>
                    <td>".$book['price']." جنيه</td>
                    <td><a href='?remove=".$book_id."' class='btn btn-sm btn-danger'>إزالة</a></td>
                  </tr>";
            $total += $book['price'];
          }
          ?>
        </tbody>
      </table>
      <div class="text-center mb-3">
        <a href="?clear_cart" class="btn btn-danger me-2">إزالة الكل</a>
        <a href="?remove_last" class="btn btn-warning">إزالة الأخير</a>
      </div>
      <h3 class="text-end text-success">الإجمالي: <?php echo $total; ?> جنيه</h3>
      <div class="text-center mt-3">
        <a href="checkout.php" class="btn btn-success btn-lg">المتابعة للدفع</a>
      </div>
    <?php } else { ?>
      <p class="text-center text-muted">العربة فارغة حالياً</p>
    <?php } ?>
  </div>

</body>
</html>
