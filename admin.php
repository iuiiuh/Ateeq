<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// إعداد الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'ateeq_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// إضافة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_recipe'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $ingredients = trim($_POST['ingredients']);
    $steps = trim($_POST['steps']);
    $coffee_type = $_POST['coffee_type'];
    $difficulty = $_POST['difficulty'];
    $prep_time = intval($_POST['prep_time']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO recipes (title, description, ingredients, steps, coffee_type, difficulty, prep_time, author_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $ingredients, $steps, $coffee_type, $difficulty, $prep_time, $_SESSION['user_id']]);
        
        $success = "تم إضافة الوصفة بنجاح!";
    } catch(PDOException $e) {
        $error = "حدث خطأ أثناء إضافة الوصفة";
    }
}

//تعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_recipe'])) {
    $recipe_id = intval($_POST['recipe_id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $ingredients = trim($_POST['ingredients']);
    $steps = trim($_POST['steps']);
    $coffee_type = $_POST['coffee_type'];
    $difficulty = $_POST['difficulty'];
    $prep_time = intval($_POST['prep_time']);
    
    try {
        $stmt = $pdo->prepare("UPDATE recipes SET title=?, description=?, ingredients=?, steps=?, coffee_type=?, difficulty=?, prep_time=? WHERE id=?");
        $stmt->execute([$title, $description, $ingredients, $steps, $coffee_type, $difficulty, $prep_time, $recipe_id]);
        
        $success = "تم تحديث الوصفة بنجاح!";
    } catch(PDOException $e) {
        $error = "حدث خطأ أثناء تحديث الوصفة";
    }
}

// حذف
if (isset($_GET['delete'])) {
    $recipe_id = intval($_GET['delete']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM recipes WHERE id = ?");
        $stmt->execute([$recipe_id]);
        
        $success = "تم حذف الوصفة بنجاح!";
    } catch(PDOException $e) {
        $error = "حدث خطأ أثناء حذف الوصفة";
    }
}

try {
    $stmt = $pdo->prepare("SELECT * FROM recipes ORDER BY created_at DESC");
    $stmt->execute();
    $recipes = $stmt->fetchAll();
} catch(PDOException $e) {
    $recipes = [];
}

$edit_recipe = null;
if (isset($_GET['edit'])) {
    $recipe_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->execute([$recipe_id]);
    $edit_recipe = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - عَتِيق</title>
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
        
        .btn-warning {
            background-color: var(--gold);
            border-color: var(--gold);
            color: var(--dark);
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .admin-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .recipe-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        
        .recipe-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">
                عَتِيق
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">الرئيسية</a>
                <a class="nav-link" href="logout.php?logout=1">تسجيل خروج</a>
            </div>
        </div>
    </nav>

    <!-- محتوى لوحة التحكم -->
    <div class="container my-5">
        <h1 class="text-center mb-4" style="color: var(--brown);">لوحة التحكم</h1>
        <p class="text-center text-muted mb-5">مرحباً <?php echo $_SESSION['username']; ?>، يمكنك إدارة الوصفات من هنا</p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success text-center"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card admin-card">
                    <div class="card-header text-white text-center py-3" style="background-color: <?php echo $edit_recipe ? 'var(--gold)' : 'var(--brown)'; ?>;">
                        <h5 class="mb-0"><?php echo $edit_recipe ? 'تعديل الوصفة' : 'إضافة وصفة جديدة'; ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <?php if($edit_recipe): ?>
                                <input type="hidden" name="edit_recipe" value="1">
                                <input type="hidden" name="recipe_id" value="<?php echo $edit_recipe['id']; ?>">
                            <?php else: ?>
                                <input type="hidden" name="add_recipe" value="1">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">عنوان الوصفة</label>
                                <input type="text" class="form-control" name="title" required
                                       value="<?php echo $edit_recipe ? htmlspecialchars($edit_recipe['title']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الوصف</label>
                                <textarea class="form-control" name="description" rows="2"><?php echo $edit_recipe ? htmlspecialchars($edit_recipe['description']) : ''; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">المقادير</label>
                                <textarea class="form-control" name="ingredients" rows="3" required 
                                          placeholder="كل مكون في سطر جديد"><?php echo $edit_recipe ? htmlspecialchars($edit_recipe['ingredients']) : ''; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">خطوات التحضير</label>
                                <textarea class="form-control" name="steps" rows="3" required 
                                          placeholder="كل خطوة في سطر جديد"><?php echo $edit_recipe ? htmlspecialchars($edit_recipe['steps']) : ''; ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">نوع القهوة</label>
                                    <select class="form-select" name="coffee_type" required>
                                        <option value="سعودية" <?php echo ($edit_recipe && $edit_recipe['coffee_type'] == 'سعودية') ? 'selected' : ''; ?>>سعودية</option>
                                        <option value="مقطرة" <?php echo ($edit_recipe && $edit_recipe['coffee_type'] =='مقطرة') ? 'selected' : ''; ?>>مقطرة</option>
                                        <option value="إسبريسو" <?php echo ($edit_recipe && $edit_recipe['coffee_type'] == 'إسبريسو') ? 'selected' : ''; ?>>إسبريسو</option>
                                        <option value="لاتيه" <?php echo ($edit_recipe && $edit_recipe['coffee_type'] == 'لاتيه') ? 'selected' : ''; ?>>لاتيه</option>
                                        <option value="كابتشينو" <?php echo ($edit_recipe && $edit_recipe['coffee_type'] == 'كابتشينو') ? 'selected' : ''; ?>>كابتشينو</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">الصعوبة</label>
                                    <select class="form-select" name="difficulty" required>
                                        <option value="easy" <?php echo ($edit_recipe && $edit_recipe['difficulty'] == 'easy') ? 'selected' : ''; ?>>سهلة</option>
                                        <option value="medium" <?php echo ($edit_recipe && $edit_recipe['difficulty'] == 'medium') ? 'selected' : ''; ?>>متوسطة</option>
                                        <option value="hard" <?php echo ($edit_recipe && $edit_recipe['difficulty'] == 'hard') ? 'selected' : ''; ?>>صعبة</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">وقت التحضير (بالدقائق)</label>
                                <input type="number" class="form-control" name="prep_time" required min="1"
                                       value="<?php echo $edit_recipe ? $edit_recipe['prep_time'] : ''; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <?php echo $edit_recipe ? 'تحديث الوصفة' : 'إضافة الوصفة'; ?>
                            </button>
                            
                            <?php if($edit_recipe): ?>
                                <a href="admin.php" class="btn btn-secondary w-100 mt-2">إلغاء التعديل</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card admin-card">
                    <div class="card-header text-white text-center py-3" style="background-color: var(--dark);">
                        <h5 class="mb-0">الوصفات الحالية (<?php echo count($recipes); ?>)</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if(empty($recipes)): ?>
                            <p class="text-center text-muted">لا توجد وصفات حتى الآن</p>
                        <?php else: ?>
                            <?php foreach($recipes as $recipe): ?>
                                <div class="recipe-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($recipe['title']); ?></h6>
                                            <p class="text-muted mb-1 small"><?php echo htmlspecialchars($recipe['description']); ?></p>
                                            <div class="d-flex gap-3 small text-muted">
                                                <span>نوع: <?php echo $recipe['coffee_type']; ?></span>
                                                <span>صعوبة: 
                                                    <?php 
                                                    $difficulty_text = [
                                                        'easy' => 'سهلة',
                                                        'medium' => 'متوسطة',
                                                        'hard' => 'صعبة'
                                                    ];
                                                    echo $difficulty_text[$recipe['difficulty']];
                                                    ?>
                                                </span>
                                                <span>⏱ <?php echo $recipe['prep_time']; ?> دقيقة</span>
                                            </div>
                                        </div>
                                        <div class="ms-3">
                                            <a href="?edit=<?php echo $recipe['id']; ?>" 
                                               class="btn btn-warning btn-sm me-1">تعديل</a>
                                            <a href="?delete=<?php echo $recipe['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('هل أنت متأكد من حذف هذه الوصفة؟')">
                                                حذف
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>