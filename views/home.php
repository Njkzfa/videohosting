<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>VideoHub - Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f9f9f9; font-family: 'Roboto', Arial, sans-serif; }
        .navbar-custom { background-color: #ffffff; border-bottom: 1px solid #e5e5e5; }
        .logo-text { font-weight: 900; font-size: 1.5rem; letter-spacing: -1px; color: #212529; }
        .logo-icon { color: #ff0000; margin-right: 5px; }
        
        .video-card { background: #fff; border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .video-player { border-radius: 12px 12px 0 0; background: #000; width: 100%; max-height: 500px; }
        
        .avatar-circle { width: 40px; height: 40px; background-color: #0d6efd; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem; }
        .comment-item { display: flex; gap: 15px; margin-bottom: 15px; }
        .comment-text { background: #f2f2f2; padding: 10px 15px; border-radius: 15px; display: inline-block; }
    </style>
</head>
<body>
    <?php $commentModel = new \App\Models\Comment(); ?>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <i class="bi bi-play-btn-fill logo-icon fs-3"></i>
                <span class="logo-text">VideoHub</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <?php if(isset($_SESSION['user'])): ?>
                    <span class="text-secondary fw-semibold d-none d-md-block">
                        <i class="bi bi-person-circle fs-5 align-middle me-1"></i> <?= htmlspecialchars($_SESSION['user']) ?>
                    </span>
                    <a href="/upload" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Создать
                    </a>
                    <a href="/logout" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="/login" class="btn btn-outline-secondary rounded-pill px-3">Войти</a>
                    <a href="/register" class="btn btn-primary rounded-pill px-3">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container px-4">
        <?php if(empty($videos)): ?>
            <div class="text-center mt-5">
                <i class="bi bi-camera-video-off text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3">Здесь пока нет видео</h3>
                <p class="text-muted">Станьте первым, кто загрузит видео на наш сервис!</p>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <?php foreach ($videos as $video): ?>
                    <div class="card video-card mb-5">
                        <video controls class="video-player">
                            <source src="/stream?id=<?= $video['id'] ?>">
                        </video>
                        
                        <div class="card-body p-4">
                            <h3 class="card-title fw-bold mb-1"><?= htmlspecialchars($video['title']) ?></h3>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle"><?= mb_substr(htmlspecialchars($video['username']), 0, 1) ?></div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($video['username']) ?></h6>
                                        <small class="text-muted"><?= $video['uploaded_at'] ?></small>
                                    </div>
                                </div>
                                <?php if(!empty($video['category_name'])): ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= htmlspecialchars($video['category_name']) ?></span>
                                <?php endif; ?>
                            </div>

                            <p class="card-text bg-light p-3 rounded-3 text-secondary" style="font-size: 0.95rem;">
                                <?= nl2br(htmlspecialchars($video['description'])) ?>
                            </p>

                            <hr class="my-4">

                            <h5 class="mb-3 fw-bold"><?= count($commentModel->getByVideoId($video['id'])) ?> комментариев</h5>
                            
                            <?php if(isset($_SESSION['user'])): ?>
                                <form method="POST" action="/comment/add" class="mb-4 d-flex gap-3">
                                    <div class="avatar-circle bg-secondary"><?= mb_substr(htmlspecialchars($_SESSION['user']), 0, 1) ?></div>
                                    <div class="flex-grow-1">
                                        <input type="hidden" name="video_id" value="<?= $video['id'] ?>">
                                        <input type="text" name="text" class="form-control border-0 border-bottom rounded-0 bg-transparent px-0" placeholder="Введите комментарий..." required style="box-shadow: none;">
                                        <div class="text-end mt-2">
                                            <button class="btn btn-primary rounded-pill px-4" type="submit">Отправить</button>
                                        </div>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-secondary"><a href="/login" class="fw-bold text-decoration-none">Войдите</a>, чтобы оставить комментарий.</div>
                            <?php endif; ?>

                            <?php 
                            $comments = $commentModel->getByVideoId($video['id']);
                            foreach ($comments as $comment): 
                            ?>
                                <div class="comment-item">
                                    <div class="avatar-circle"><?= mb_substr(htmlspecialchars($comment['username']), 0, 1) ?></div>
                                    <div>
                                        <div class="comment-text">
                                            <b class="me-1"><?= htmlspecialchars($comment['username']) ?></b> 
                                            <?= htmlspecialchars($comment['text']) ?>
                                        </div>
                                        <small class="text-muted ms-2" style="font-size: 0.75rem;"><?= $comment['created_at'] ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>