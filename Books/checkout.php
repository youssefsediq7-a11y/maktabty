<?php
session_start();
include 'config.php';

if(isset($_POST['checkout'])) {
  
  unset($_SESSION['cart']);
  $message = "تم تأكيد الطلب بنجاح! شكراً لك.";
}

$total = 0;
if(isset($_SESSION['cart'])) {
  foreach($_SESSION['cart'] as $book_id) {
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$book_id");
    $book = mysqli_fetch_assoc($result);
    $total += $book['price'];
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الدفع</title>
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
          <li class="nav-item"><a class="nav-link active" href="checkout.php">الدفع</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5 pt-5">
    <h1 class="text-center mb-4 text-primary">🛒 الدفع</h1>

    <?php if(isset($message)) { ?>
      <div class="alert alert-success"><?php echo $message; ?></div>
    <?php } elseif(!empty($_SESSION['cart'])) { ?>
      <h3>ملخص الطلب:</h3>
      <ul class="list-group mb-4">
        <?php
        foreach($_SESSION['cart'] as $book_id) {
          $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$book_id");
          $book = mysqli_fetch_assoc($result);
          echo "<li class='list-group-item'>{$book['title']} - {$book['price']} جنيه</li>";
        }
        ?>
      </ul>
      <h4 class="text-end">الإجمالي: <?php echo $total; ?> جنيه</h4>

      <form method="post" class="mt-4">
        <h4>معلومات الدفع:</h4>
        <div class="row">
          <div class="col-md-6">
            <label>الاسم الكامل</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" required>
          </div>
        </div>
        <div class="mt-3">
          <label>العنوان</label>
          <textarea name="address" class="form-control" required></textarea>
        </div>
        <div class="row mt-3">
          <div class="col-md-6">
            <label>رقم البطاقة</label>
            <input type="text" name="card_number" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label>تاريخ الانتهاء</label>
            <input type="text" name="expiry" class="form-control" placeholder="MM/YY" required>
          </div>
          <div class="col-md-3">
            <label>CVV</label>
            <input type="text" name="cvv" class="form-control" required>
          </div>
        </div>
        <button type="submit" name="checkout" class="btn btn-success mt-3">إتمام الدفع</button>
      </form>
    <?php } else { ?>
      <p class="text-center text-muted">العربة فارغة. <a href="products.php">تسوق الآن</a></p>
    <?php } ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>