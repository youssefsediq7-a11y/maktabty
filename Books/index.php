<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مكتبة الكتب</title>
  <!-- ربط Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar ثابتة -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">مكتبتي</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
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

  <!-- Hero Section -->
  <div class="container text-center mt-5 pt-5">
    <h1 class="display-4 fw-bold text-primary">أهلاً بك في مكتبتي </h1>
    <p class="lead text-muted">موقع تحت تصميم يوسف الصديق لبيع الكتب بجميع التخصصات</p>
    <p class="fs-5">خيال • دين • ثقافة • تطوير الذات • روايات</p>
    <a href="products.php" class="btn btn-success btn-lg mt-3">تسوق الآن</a>
  </div>

  <!-- قسم التخصصات -->
<div class="container mt-5">
  <h2 class="text-center mb-4">تخصصات الكتب</h2>
  <div class="row g-4">

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">خيال</h5>
          <p class="card-text">رحلات ومغامرات في عوالم جديدة</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">دين</h5>
          <p class="card-text">كتب دينية متنوعة لفهم أعمق</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">ثقافة</h5>
          <p class="card-text">توسيع مداركك ومعرفتك العامة</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">تطوير الذات</h5>
          <p class="card-text">ارتقِ بنفسك وحقق أهدافك</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">روايات</h5>
          <p class="card-text">قصص مشوقة من مختلف الثقافات</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">تاريخ</h5>
          <p class="card-text">تعرف على أحداث الماضي ودروسه</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">علوم</h5>
          <p class="card-text">اكتشف أسرار الكون والعلوم الحديثة</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">أدب</h5>
          <p class="card-text">أعمال أدبية وشعرية خالدة</p>
        </div>
      </div>
    </div>

  </div>
</div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
