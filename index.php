<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عَتِيق - مدونة وصفات القهوة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown: #8B4513;
            --gold: #D4AF37;
            --cream: #F5F5DC;
            --dark: #2C1810;
        }
        
        body {
            background-color: var(--cream);
            font-family: 'Cairo', sans-serif;
        }
        
        .navbar {
            background-color: var(--dark) !important;
        }
        
        .btn-primary {
            background-color: var(--brown);
            border-color: var(--brown);
        }
        
        .btn-primary:hover {
            background-color: var(--gold);
            border-color: var(--gold);
            color: var(--dark);
        }
        
        .recipe-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
            background: white;
        }
        
        .recipe-card:hover {
            transform: translateY(-5px);
        }
        
        .hero-section {
            background: linear-gradient(rgba(44, 24, 16, 0.8), rgba(44, 24, 16, 0.8)), 
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }
    </style>
</head>
<body>
    <!-- الهيدر -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">
                عَتِيق
            </a>
            
            <div class="navbar-nav">
                <?php if($is_logged_in): ?>
                    <?php if($is_admin): ?>
                        <a class="nav-link" href="admin.php">لوحة التحكم</a>
                    <?php endif; ?>
                    <a class="nav-link" href="logout.php?logout=1">تسجيل خروج</a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">تسجيل دخول</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">عَتِيق</h1>
            <p class="lead mb-4">مدونة وصفات القهوة الفاخرة - حيث تصبح كل وصفة تراثاً</p>
            <?php if(!$is_logged_in): ?>
                <a href="register.php" class="btn btn-primary btn-lg">انضم إلينا</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- وصفات -->
<div class="container my-5">
    <h2 class="text-center mb-4" style="color: var(--primary);">أحدث الوصفات</h2>
    
    <div class="row">
        <?php
    
        $pdo = new PDO("mysql:host=localhost;dbname=ateeq_db", "root", "");
        $stmt = $pdo->query("SELECT * FROM recipes ORDER BY created_at DESC LIMIT 6");
        $recipes = $stmt->fetchAll();
        
        foreach($recipes as $recipe):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card recipe-card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($recipe['description']); ?></p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark">
                            <?php echo $recipe['coffee_type']; ?>
                        </span>
                        <span class="text-muted">⏱ <?php echo $recipe['prep_time']; ?> دقيقة</span>
                    </div>
                    <a href="recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary w-100">
                        عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>