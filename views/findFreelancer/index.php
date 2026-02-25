<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Знайти фахівця</h2>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (!empty($freelancers)): ?>
            <?php foreach ($freelancers as $freelancer): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 text-center p-3">
                        <div class="card-body">
                            <div class="mb-3">
                                <?php if (!empty($freelancer['avatar'])): ?>
                                    <img src="/uploads/avatars/<?= $freelancer['avatar'] ?>" class="rounded-circle img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                        <i class="bi bi-person text-secondary" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <h5 class="card-title fw-bold"><?= htmlspecialchars($freelancer['name']) ?></h5>
                            <p class="text-muted small mb-3">На платформі з <?= date('m.Y', strtotime($freelancer['created_at'])) ?></p>

                            <div class="mb-3">
                                <span class="badge bg-light text-dark border">PHP</span>
                                <span class="badge bg-light text-dark border">JS</span>
                                <span class="badge bg-light text-dark border">SQL</span>
                            </div>

                            <a href="/index.php?route=profile/view&id=<?= $freelancer['id'] ?>" class="btn btn-outline-primary rounded-pill w-100">
                                Переглянути профіль
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Фрілансерів поки що не знайдено.</p>
            </div>
        <?php endif; ?>
    </div>
</div>