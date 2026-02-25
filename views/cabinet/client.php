<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold"><i class="bi bi-briefcase text-success me-2"></i> Кабінет замовника</h2>
                <p class="text-muted mb-0">Вітаємо, <?= htmlspecialchars($user['name']) ?>! Керуйте своїми проєктами тут.</p>
            </div>
            <a href="/index.php?route=project/create" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Створити проєкт
            </a>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 bg-light h-100 p-4 d-flex flex-row align-items-center">
                <div class="bg-white p-3 rounded-circle shadow-sm me-4">
                    <i class="bi bi-wallet2 text-success fs-3"></i>
                </div>
                <div>
                    <p class="text-muted mb-1">Витрачено на проєкти</p>
                    <h3 class="fw-bold mb-0">0 ₴</h3> </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 bg-light h-100 p-4 d-flex flex-row align-items-center">
                <div class="bg-white p-3 rounded-circle shadow-sm me-4">
                    <i class="bi bi-kanban text-primary fs-3"></i>
                </div>
                <div>
                    <p class="text-muted mb-1">Опубліковано завдань</p>
                    <h3 class="fw-bold mb-0"><?= count($projects) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom pt-3 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Мої замовлення</h5>
                    <span class="badge bg-secondary"><?= count($projects) ?> активних</span>
                </div>

                <div class="card-body p-0">
                    <?php if (empty($projects)): ?>
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.5;"></i>
                            <p class="mt-3 mb-0">Ви ще не створили жодного проєкту.</p>
                            <p class="small">Опублікуйте своє перше завдання, щоб знайти виконавців!</p>
                            <a href="/index.php?route=project/create" class="btn btn-outline-success mt-3 rounded-pill px-4 shadow-sm">Створити проєкт</a>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush rounded-bottom">
                            <?php foreach ($projects as $project): ?>
                                <a href="/index.php?route=project/view&id=<?= $project['id'] ?>" class="list-group-item list-group-item-action p-4 border-bottom">

                                    <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                        <h5 class="mb-0 fw-bold text-primary pe-3"><?= htmlspecialchars($project['title']) ?></h5>
                                        <h5 class="mb-0 text-success fw-bold text-nowrap"><?= number_format($project['budget'], 0, '.', ' ') ?> ₴</h5>
                                    </div>

                                    <p class="text-muted mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= htmlspecialchars(strip_tags($project['description'])) ?>
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex gap-2">
                                            <?php if ($project['status'] === 'open'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill">
                                                    <i class="bi bi-door-open me-1"></i> Відкритий
                                                </span>
                                            <?php elseif ($project['status'] === 'in_progress'): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill">
                                                    <i class="bi bi-tools me-1"></i> В роботі
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle rounded-pill">
                                                    <i class="bi bi-check2-all me-1"></i> Завершено
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <small class="text-muted"><i class="bi bi-clock me-1"></i> Створено: <?= date('d.m.Y', strtotime($project['created_at'])) ?></small>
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