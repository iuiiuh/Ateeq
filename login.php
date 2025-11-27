<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=ateeq_db", "root", "");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email && $password) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit;
            } else {
                $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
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
    <title>تسجيل الدخول - عَتِيق</title>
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
        
        .login-container {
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
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="text-center mb-4">
                        <h1 class="brand-text">عَتِيق</h1>
                        <p class="text-muted">مدونة وصفات القهوة الفاخرة</p>
                    </div>

                    <div class="card shadow">
                        <div class="card-header text-white text-center py-3" style="background-color: var(--primary);">
                            <h4 class="mb-0">تسجيل الدخول</h4>
                        </div>
                        <div class="card-body p-4">
                            <?php if(!empty($error)): ?>
                                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" name="email" required 
                                           placeholder="أدخل بريدك الإلكتروني">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">كلمة المرور</label>
                                    <input type="password" class="form-control" name="password" required 
                                           placeholder="أدخل كلمة المرور">
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 py-2">تسجيل الدخول</button>
                            </form>

                            <div class="text-center mt-3">
                                <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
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
    let email = document.querySelector('input[name="email"]').value;
    let password = document.querySelector('input[name="password"]').value;
    
    if (!email || !password) {
        e.preventDefault();
        alert('يرجى ملء جميع الحقول');
    }
});
</script>
</body>
</html>