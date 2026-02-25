<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-5">
                    <i class="bi bi-person-circle text-primary opacity-75 mb-3" style="font-size: 6rem;"></i>
                    <h2 class="fw-bold mb-1"><?= htmlspecialchars($freelancer['name']) ?></h2>
                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">Фрілансер</span>
                    <p class="text-muted">ID: #<?= htmlspecialchars($freelancer['id']) ?> | На сайті з <?= date('Y', strtotime($freelancer['created_at'] ?? 'now')) ?> року</p>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client'): ?>
                        <div class="mt-4">
                            <button type="button" class="btn btn-success btn-lg rounded-pill px-5 shadow-sm" data-bs-toggle="modal" data-bs-target="#offerProjectModal">
                                <i class="bi bi-briefcase me-2"></i> Запропонувати замовлення
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Про фрілансера</h5>
                    <p class="text-muted">Тут може бути опис навичок, портфоліо та досвід роботи фрілансера. Наразі користувач ще не додав детальну інформацію про себе.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client'): ?>
    <div class="modal fade" id="offerProjectModal" tabindex="-1" aria-labelledby="offerProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="offerProjectModalLabel">Запропонувати проєкт</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="/index.php?route=project/offerDirectly" method="POST">
                    <div class="modal-body">
                        <p class="text-muted small">Оберіть один з ваших відкритих проєктів, щоб запропонувати його <strong><?= htmlspecialchars($freelancer['name']) ?></strong>.</p>

                        <input type="hidden" name="freelancer_id" value="<?= $freelancer['id'] ?>">

                        <div class="mb-3">
                            <label for="projectSelect" class="form-label fw-bold">Ваші відкриті проєкти:</label>
                            <?php if (empty($clientProjects)): ?>
                                <div class="alert alert-warning small">У вас немає відкритих проєктів. <a href="/index.php?route=project/create" class="alert-link">Створіть новий проєкт</a>, щоб запропонувати його.</div>
                            <?php else: ?>
                                <select class="form-select" id="projectSelect" name="project_id" required>
                                    <option value="" disabled selected>-- Оберіть проєкт --</option>
                                    <?php foreach ($clientProjects as $cp): ?>
                                        <option value="<?= $cp['id'] ?>"><?= htmlspecialchars($cp['title']) ?> (<?= number_format($cp['budget'], 0, '.', ' ') ?> ₴)</option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-bold">Повідомлення (необов'язково)</label>
                            <textarea class="form-control" id="message" name="message" rows="3" placeholder="Напишіть, чому ви хочете працювати саме з ним..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                        <button type="submit" class="btn btn-primary" <?= empty($clientProjects) ? 'disabled' : '' ?>>Відправити пропозицію</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>