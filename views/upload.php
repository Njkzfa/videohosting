<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Загрузка видео - VideoHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Roboto', Arial, sans-serif; }
        .upload-card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-control, .form-select { border-radius: 8px; padding: 12px; border: 1px solid #dfe1e5; }
        .form-control:focus, .form-select:focus { box-shadow: none; border-color: #0d6efd; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="mb-4">
                    <a href="/" class="text-decoration-none text-secondary fw-semibold"><i class="bi bi-arrow-left"></i> На главную</a>
                </div>

                <div class="card upload-card">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4 text-center">Загрузка видео</h3>
                        
                        <form method="POST" action="/upload" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Название</label>
                                <input type="text" name="title" class="form-control form-control-lg" placeholder="Придумайте название вашего видео" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Категория</label>
                                <select name="category_id" class="form-select form-select-lg">
                                    <option value="">Без категории</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Описание</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Расскажите о чем ваше видео..."></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small">Файл видео</label>
                                <input type="file" name="video" class="form-control form-control-lg" accept="video/mp4, video/webm" required>
                                <div class="form-text">Поддерживаются форматы MP4 и WebM.</div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold mt-2">
                                <i class="bi bi-cloud-arrow-up me-2"></i> Опубликовать
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>