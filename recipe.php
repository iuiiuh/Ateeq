<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$pdo = new PDO("mysql:host=localhost;dbname=ateeq_db", "root", "");

$recipe_id = $_GET['id'] ?? 0;

if(!$is_logged_in) {
    header("Location: login.php");
    exit;
}

if($recipe_id == 0) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$recipe_id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recipe['title']); ?> - عَتِيق</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8B4513;
            --secondary: #D4AF37;
            --light: #F5F5DC;
            --dark: #2C1810;
        }
        
        body {
            background-color: var(--light);
            font-family: 'Cairo', sans-serif;
            padding-top: 0;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            padding: 12px 0;
        }
        
        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: white !important;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            color: white;
            margin-left: 15px;
        }
        
        .btn-outline-light {
            border-color: white;
            color: white;
        }
        
        .btn-outline-light:hover {
            background-color: white;
            color: var(--dark);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .recipe-header {
            background: linear-gradient(rgba(139, 69, 19, 0.9), rgba(139, 69, 19, 0.9));
            color: white;
            padding: 60px 0;
            text-align: center;
            margin-top: 0;
        }
        
        .ingredients-box, .steps-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .ingredient-item, .step-item {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .ingredient-item:last-child, .step-item:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .navbar-content {
                flex-direction: column;
                gap: 10px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .user-info {
                margin-left: 0;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <a class="navbar-brand" href="index.php">
                    عَتِيق
                </a>
                
                <div class="nav-links">
                    <?php if($is_logged_in): ?>
                        <span class="user-info">مرحباً، <?php echo $_SESSION['username']; ?></span>
                        <?php if($is_admin): ?>
                            <a class="btn btn-outline-light btn-sm" href="admin.php">لوحة التحكم</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="login.php">تسجيل الدخول</a>
                        <a class="btn btn-outline-light btn-sm" href="register.php">إنشاء حساب</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- تفاصيل الوصفة -->
    <div class="recipe-header">
        <div class="container">
            <h1 class="display-4 fw-bold"><?php echo htmlspecialchars($recipe['title']); ?></h1>
            <p class="lead mb-4"><?php echo htmlspecialchars($recipe['description']); ?></p>
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <span class="badge bg-warning text-dark fs-6"><?php echo $recipe['coffee_type']; ?></span>
                <span class="badge bg-success fs-6">
                    <?php 
                    $difficulty_text = [
                        'easy' => 'سهلة',
                        'medium' => 'متوسطة', 
                        'hard' => 'صعبة'
                    ];
                    echo $difficulty_text[$recipe['difficulty']];
                    ?>
                </span>
                <span class="badge bg-info fs-6">⏱ <?php echo $recipe['prep_time']; ?> دقيقة</span>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <!-- المقادير -->
            <div class="col-md-6">
                <div class="ingredients-box">
                    <h3 class="mb-4" style="color: var(--primary);">🛒 المقادير</h3>
                    <?php
                    $ingredients = explode("\n", $recipe['ingredients']);
                    foreach($ingredients as $ingredient):
                        if(trim($ingredient)):
                    ?>
                        <div class="ingredient-item">
                            <span>• <?php echo htmlspecialchars(trim($ingredient)); ?></span>
                        </div>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>

            <!-- الخطوات -->
            <div class="col-md-6">
                <div class="steps-box">
                    <h3 class="mb-4" style="color: var(--primary);">👨‍🍳 خطوات التحضير</h3>
                    <?php
                    $steps = explode("\n", $recipe['steps']);
                    $step_number = 1;
                    foreach($steps as $step):
                        if(trim($step)):
                    ?>
                        <div class="step-item">
                            <strong>الخطوة <?php echo $step_number++; ?>:</strong>
                            <span><?php echo htmlspecialchars(trim($step)); ?></span>
                        </div>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">← العودة للرئيسية</a>
            <?php if($is_admin): ?>
                <a href="admin.php?edit=<?php echo $recipe['id']; ?>" class="btn btn-warning btn-lg">تعديل الوصفة</a>
            <?php endif; ?>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>