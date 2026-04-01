<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تواصل معنا</title>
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
          <li class="nav-item"><a class="nav-link active" href="contact.php">تواصل معنا</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- محتوى الصفحة -->
  <div class="container mt-5 pt-5">
    <h1 class="text-center text-primary mb-4">تواصل معنا</h1>
    <div class="card shadow-sm p-4">
      <form>
        <div class="mb-3">
          <label class="form-label">الاسم</label>
          <input type="text" class="form-control" placeholder="اكتب اسمك هنا">
        </div>
        <div class="mb-3">
          <label class="form-label">البريد الإلكتروني</label>
          <input type="email" class="form-control" placeholder="example@email.com">
        </div>
        <div class="mb-3">
          <label class="form-label">رسالتك</label>
          <textarea class="form-control" rows="4" placeholder="اكتب رسالتك هنا"></textarea>
        </div>
        <button type="submit" class="btn btn-success">إرسال</button>
      </form>
    </div>
  </div>
</body>
</html>
