<div class="container py-5">
    <h2 class="mb-4 fw-bold">Доступні замовлення</h2>

    <div class="row">
        <div class="col-lg-12">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge bg-soft-success text-success mb-2">
                                        <?= htmlspecialchars($project['category_name']) ?>
                                    </span>
                                    <h4 class="fw-bold"><?= htmlspecialchars($project['title']) ?></h4>
                                    <p class="text-muted small">
                                        <i class="bi bi-person"></i> <?= htmlspecialchars($project['client_name']) ?> •
                                        <i class="bi bi-clock"></i> <?= date('d.m.Y', strtotime($project['created_at'])) ?>
                                    </p>
                                </div>
                                <div class="text-end">
                                    <h4 class="text-success fw-bold"><?= number_format($project['budget'], 0, '.', ' ') ?> ₴</h4>
                                    <a href="/index.php?route=project/view&id=<?= $project['id'] ?>" class="btn btn-primary rounded-pill px-4">Деталі</a>
                                </div>
                            </div>
                            <hr>
                            <p class="card-text text-secondary text-truncate" style="max-height: 50px;">
                                <?= htmlspecialchars($project['description']) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <img src="/assets/img/empty.svg" alt="No projects" style="width: 150px;">
                    <p class="mt-3 text-muted">Наразі немає активних замовлень. Будьте першим!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>