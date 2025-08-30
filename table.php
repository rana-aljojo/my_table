<?php
// بيانات الطلاب
$students = [
    ['stdNo'=>'220222618','stdName'=>'Rana Aljojo','stdEmail'=>'ranajojo200@icloud.com','stdGAP'=>85.7],
    ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7],
    ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5],
    ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7],
    ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>92.4],
    ['stdNo'=>'10007','stdName'=>'Mohammed Ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>67.3],
    
];
$total = count($students);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>جدول الطلاب</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #FFB6C1, #f472b6, #ec4899);
      color: #2c2c2c;
      font-family: "Cairo", sans-serif;
    }
    .card {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid #FFB6C1;
      border-radius: 1rem;
      backdrop-filter: blur(6px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.2);
    }
    .table thead th {
      background: #FFB6C1;
      color: #fff;
      text-align: center;
      font-weight: 600;
      border: 2px solid #FFB6C1;
    }
    .table td {
      border: 1px solid #FFB6C1;
    }
    .table tbody tr:hover {
      background-color: rgba(255, 182, 193, 0.25);
      transition: 0.3s;
    }
    .badge-count {
      background: #FFB6C1;
      color: #2c2c2c;
      font-size: 0.9rem;
      padding: 0.6em 1em;
      border-radius: 30px;
      font-weight: bold;
      box-shadow: 0 3px 6px rgba(0,0,0,0.2);
      border: 2px solid #fff;
    }
    /* ألوان GPA */
    .gap-high {
      color: #155724;
      background: #d4edda;
      padding: 4px 10px;
      border-radius: 10px;
      font-weight: bold;
      border: 1px solid #28a745;
    }
    .gap-medium {
      color: #856404;
      background: #fff3cd;
      padding: 4px 10px;
      border-radius: 10px;
      font-weight: bold;
      border: 1px solid #ffc107;
    }
    .gap-low {
      color: #721c24;
      background: #f8d7da;
      padding: 4px 10px;
      border-radius: 10px;
      font-weight: bold;
      border: 1px solid #dc3545;
    }
    /* البريد الأزرق بدون hover */
    a {
      color: #007BFF; /* أزرق */
      text-decoration: none;
      font-weight: 500;
    }
    a:hover {
      color: #007BFF; /* نفس اللون */
      text-decoration: none; /* بدون خط */
    }
    .page-title {
      color: #fff;
      font-weight: 700;
      text-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <div class="container py-5">

    <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 page-title"> جدول الطلاب</h1>
      <span class="badge-count">
        عدد الطلاب: <?= $total ?>
      </span>
    </div>

    <div class="card p-4">
      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th>#</th>
              <th> رقم الطالب</th>
              <th> الاسم</th>
              <th> البريد</th>
              <th> المعدل</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($students as $i => $st): ?>
              <tr>
                <td class="fw-semibold"><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($st['stdNo']) ?></td>
                <td><?= htmlspecialchars($st['stdName']) ?></td>
                <td>
                  <a href="mailto:<?= htmlspecialchars($st['stdEmail']) ?>">
                    <?= htmlspecialchars($st['stdEmail']) ?>
                  </a>
                </td>
                <td>
                  <?php
                    $gap = (float)$st['stdGAP'];
                    if ($gap >= 90) {
                        $class = "gap-high";
                    } elseif ($gap >= 75) {
                        $class = "gap-medium";
                    } else {
                        $class = "gap-low";
                    }
                    echo "<span class='$class'>".number_format($gap, 1)."</span>";
                  ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-center text-secondary">
                ✅ تم عرض <?= $total ?> طالب/ـة
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

  </div>
</body>
</html>







