<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i> Мій кабінет</h2>
            <p class="text-muted">Керуйте своїми проєктами та налаштуваннями профілю.</p>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-4">
                    <i class="bi bi-person-circle text-secondary opacity-50" style="font-size: 6rem;"></i>
                    <h4 class="card-title mt-3 fw-bold"><?= htmlspecialchars($user['name']) ?></h4>
                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">
                        <?= htmlspecialchars(ucfirst($user['role'])) ?>
                    </span>
                    <p class="text-muted small">ID користувача: #<?= htmlspecialchars($user['id']) ?></p>

                    <hr class="text-secondary opacity-25">

                    <button class="btn btn-outline-primary w-100 rounded-pill shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i> Редагувати профіль
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom border-secondary border-opacity-25 pt-3 pb-2">
                    <ul class="nav nav-tabs card-header-tabs" id="cabinetTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active text-dark fw-medium" href="#">Мої проєкти</a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4" style="min-height: 300px;">
                    <?php if (empty($jobs)): ?>
                        <div class="text-center text-muted d-flex flex-column justify-content-center align-items-center h-100 mt-4">
                            <i class="bi bi-folder2-open" style="font-size: 4rem; opacity: 0.5;"></i>
                            <h5 class="mt-3">У вас поки немає активних проєктів</h5>
                            <p class="small">Тут будуть відображатися ваші поточні завдання або замовлення.</p>
                            <a href="/index.php?route=findJob/index" class="btn btn-primary rounded-pill px-4 mt-2 shadow-sm">Знайти роботу</a>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush mt-2">
                            <?php foreach ($jobs as $job): ?>
                                <a href="/index.php?route=project/view&id=<?= $job['id'] ?>" class="list-group-item list-group-item-action p-4 border rounded mb-3 shadow-sm">

                                    <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                        <h5 class="mb-0 fw-bold text-primary pe-3"><?= htmlspecialchars($job['title']) ?></h5>
                                        <h5 class="mb-0 text-success fw-bold text-nowrap"><?= number_format($job['budget'], 0, '.', ' ') ?> ₴</h5>
                                    </div>

                                    <?php if (!empty($job['client_name'])): ?>
                                        <p class="text-muted mb-3 small">
                                            Замовник: <span class="fw-bold text-dark"><?= htmlspecialchars($job['client_name']) ?></span>
                                        </p>
                                    <?php endif; ?>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <?php if ($job['status'] === 'in_progress'): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-2">
                                                    <i class="bi bi-tools me-1"></i> В роботі
                                                </span>
                                            <?php elseif ($job['status'] === 'completed'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2">
                                                    <i class="bi bi-check2-all me-1"></i> Завершено
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary rounded-pill px-3 py-2"><?= htmlspecialchars($job['status']) ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> Взято: <?= date('d.m.Y', strtotime($job['created_at'])) ?></small>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>