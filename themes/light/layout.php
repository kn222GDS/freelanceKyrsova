<!DOCTYPE html>
<html lang="uk" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'FreelanceHub — Твій шлях до успіху' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="h-100 d-flex flex-column">

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/"><i class="bi bi-lightning-fill"></i> FreelanceHub</a>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/index.php?route=findJob/index">Знайти роботу</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?route=findFreelancer/index">Знайти фрилансера</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/index.php?route=cabinet/index" class="text-decoration-none fw-medium text-dark d-flex align-items-center me-3 hover-primary">
                            <i class="bi bi-person-circle text-primary fs-4 me-2"></i>
                            <span><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                        </a>
                        <a href="/index.php?route=auth/logout" class="btn btn-outline-danger btn-sm rounded-pill px-3">Вийти</a>
                    <?php else: ?>
                        <a href="/index.php?route=auth/auth" class="btn btn-link text-decoration-none text-dark fw-medium">Увійти</a>
                        <a href="/index.php?route=auth/register" class="btn btn-primary px-4 rounded-pill shadow-sm">Реєстрація</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="py-4 flex-grow-1">
    <?= $content ?? '' ?>
</main>

<footer class="bg-dark text-light py-4 mt-auto">
    <div class="container text-center">
        <small>&copy; <?= date('Y') ?> FreelanceHub Inc.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>