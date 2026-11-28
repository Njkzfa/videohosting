<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - VideoHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Roboto', Arial, sans-serif; }
        .auth-card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-control { border-radius: 8px; padding: 12px; }
        .form-control:focus { box-shadow: none; border-color: #0d6efd; }
        .logo-icon { color: #ff0000; font-size: 3rem; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <a href="/" class="text-decoration-none">
                        <i class="bi bi-play-btn-fill logo-icon"></i>
                        <h2 class="fw-bold text-dark mt-2">VideoHub</h2>
                    </a>
                </div>
                
                <div class="card auth-card">
                    <div class="card-body p-5">
                        <h4 class="text-center mb-4 fw-semibold">Создать аккаунт</h4>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger border-0 rounded-3 text-center">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/register">
                            <div class="mb-3">
                                <input type="text" name="username" class="form-control" placeholder="Придумайте логин" required>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            
                            <div class="mb-4">
                                <input type="password" name="password" class="form-control" placeholder="Придумайте пароль" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">Зарегистрироваться</button>
                        </form>

                        <div class="text-center mt-4 pt-3 border-top">
                            <span class="text-muted">Уже есть аккаунт?</span> 
                            <a href="/login" class="text-decoration-none fw-semibold">Войти</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>