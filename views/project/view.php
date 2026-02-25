<?php if (
    isset($_SESSION['user']) &&
    $_SESSION['user']['role'] === 'freelancer' &&
    $project['status'] === 'in_progress' &&
    $project['freelancer_id'] == $_SESSION['user']['id']
): ?>
    <div class="mt-4 p-4 bg-success bg-opacity-10 border border-success border-opacity-25 rounded text-center shadow-sm">
        <h5 class="fw-bold text-success mb-2"><i class="bi bi-tools"></i> Ви працюєте над цим проєктом</h5>
        <p class="text-muted small mb-4">Коли ви повністю закінчите роботу і здасте її замовнику, натисніть кнопку нижче.</p>

        <a href="/index.php?route=project/complete&id=<?= $project['id'] ?>"
           class="btn btn-success btn-lg rounded-pill px-5 shadow"
           onclick="return confirm('Ви впевнені, що хочете завершити цей проєкт? Замовник побачить, що робота виконана.');">
            <i class="bi bi-check-circle-fill me-2"></i> Позначити як виконано
        </a>
    </div>
<?php endif; ?>

<?php if ($project['status'] === 'completed'): ?>
    <div class="mt-4 p-3 bg-light border border-success rounded text-center text-muted shadow-sm">
        <h5 class="mb-0 text-success"><i class="bi bi-check-all me-2"></i> Цей проєкт успішно завершено!</h5>
    </div>
<?php endif; ?>
<?php if (
        isset($_SESSION['user']) &&
        $_SESSION['user']['role'] === 'freelancer' &&
        $project['status'] === 'open'
): ?>
    <div class="card mb-5 border-primary shadow-sm">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">Бажаєте виконати цей проєкт?</h4>
            <p class="text-muted">Запропонуйте свою ціну та терміни, щоб замовник міг обрати вас.</p>

            <button type="button" class="btn btn-primary btn-lg rounded-pill px-5" data-bs-toggle="modal" data-bs-target="#proposalModal">
                <i class="bi bi-send-fill me-2"></i> Залишити відгук
            </button>
        </div>
    </div>
<?php endif; ?>
<div class="modal fade" id="proposalModal" tabindex="-1" aria-labelledby="proposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="proposalModalLabel">Ваша пропозиція</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/index.php?route=project/submitProposal" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="project_id" value="<?= $project['id'] ?>">

                    <div class="mb-3">
                        <label for="price" class="form-label fw-bold">Ваша ціна (₴)</label>
                        <div class="input-group">
                            <input type="number" class="form-control form-control-lg" id="price" name="price" placeholder="Наприклад: 5000" required>
                            <span class="input-group-text text-success fw-bold">₴</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="cover_letter" class="form-label fw-bold">Супровідний лист</label>
                        <textarea class="form-control" id="cover_letter" name="cover_letter" rows="5"
                                  placeholder="Опишіть ваш досвід та як ви плануєте виконати це завдання..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Скасувати</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">
                        <i class="bi bi-send-check me-1"></i> Відправити пропозицію
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="mt-5">
    <h4 class="fw-bold mb-4">Відгуки фрілансерів</h4>

    <?php if (empty($proposals)): ?>
        <p class="text-muted">Поки що немає жодного відгуку. Будьте першим!</p>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($proposals as $proposal): ?>
                <div class="list-group-item p-4 mb-3 border rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <h5 class="fw-bold text-primary mb-1">
                                Фрілансер #<?= htmlspecialchars($proposal['freelancer_id']) ?>
                            </h5>
                            <h6 class="text-success fw-bold"><?= number_format($proposal['price'], 0, '.', ' ') ?> ₴</h6>
                            <p class="mt-2 text-muted mb-0"><?= nl2br(htmlspecialchars($proposal['cover_letter'])) ?></p>
                            <small class="text-secondary"><i class="bi bi-clock"></i> <?= date('d.m.Y H:i', strtotime($proposal['created_at'])) ?></small>
                        </div>

                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client' && $project['status'] === 'open'): ?>
                            <div class="ms-3">
                                <a href="/index.php?route=project/acceptProposal&project_id=<?= $project['id'] ?>&freelancer_id=<?= $proposal['freelancer_id'] ?>"
                                   class="btn btn-success rounded-pill px-4 shadow-sm"
                                   onclick="return confirm('Ви впевнені, що хочете доручити роботу цьому фрілансеру?');">
                                    <i class="bi bi-check2-circle me-1"></i> Обрати виконавцем
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>