<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ateeq_db", "root", "");
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($full_name && $email && $username && $password) {
        try {
           
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
            $stmt->execute([$email, $username]);
            
            if ($stmt->rowCount() > 0) {
                $error = "البريد الإلكتروني أو اسم المستخدم موجود مسبقاً";
            } else {
              
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
            
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$full_name, $email, $username, $hashed_password]);
                
                $success = "تم إنشاء الحساب بنجاح! يمكنك <a href='login.php'>تسجيل الدخول</a> الآن";
            }
        } catch(PDOException $e) {
            $error = "حدث خطأ في النظام";
        }
    } else {
        $error = "جميع الحقول مطلوبة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - عَتِيق</title>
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
        }
        
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: var(--dark);
        }
        
        .brand-text {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="text-center mb-4">
                        <h1 class="brand-text">عَتِيق</h1>
                        <p class="text-muted">أنشئ حسابك الجديد</p>
                    </div>

                    <div class="card shadow">
                        <div class="card-header text-white text-center py-3" style="background-color: var(--dark);">
                            <h4 class="mb-0">إنشاء حساب جديد</h4>
                        </div>
                        <div class="card-body p-4">
                            <?php if(!empty($error)): ?>
                                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <?php if(!empty($success)): ?>
                                <div class="alert alert-success text-center"><?php echo $success; ?></div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">الاسم الكامل</label>
                                    <input type="text" class="form-control" name="full_name" required 
                                           placeholder="أدخل اسمك الكامل">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" name="email" required 
                                           placeholder="example@email.com">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">اسم المستخدم</label>
                                    <input type="text" class="form-control" name="username" required 
                                           placeholder="اختر اسم مستخدم">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">كلمة المرور</label>
                                    <input type="password" class="form-control" name="password" required 
                                           placeholder="اختر كلمة مرور قوية">
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 py-2">إنشاء الحساب</button>
                            </form>

                            <div class="text-center mt-3">
                                <p>لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    let password = document.querySelector('input[name="password"]').value;
    let email = document.querySelector('input[name="email"]').value;
    let errors = [];
    
    if (password.length < 6) {
        errors.push('كلمة المرور يجب أن تكون 6 أحرف على الأقل');
    }
    

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        errors.push('صيغة البريد الإلكتروني غير صحيحة');
    }
    
    if (errors.length > 0) {
        e.preventDefault();
        alert('يرجى تصحيح الأخطاء التالية:\n' + errors.join('\n'));
    }
});
</script>
</body>
</html>