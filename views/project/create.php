<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="bi bi-file-earmark-plus text-success me-2"></i> Створити нове замовлення</h2>
                <a href="/index.php?route=cabinet/index" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left"></i> Назад в кабінет
                </a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <div id="projectMessage" class="d-none alert py-2 small" role="alert"></div>

                    <form id="createProjectForm" action="/index.php?route=project/create" method="POST">

                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">Назва проєкту <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control bg-light" placeholder="Наприклад: Зробити дизайн лендінгу" required>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Детальний опис <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control bg-light" rows="6" placeholder="Опишіть вимоги..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">Категорія <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select bg-light" required>
                                <option value="" selected disabled>Оберіть категорію...</option>
                                <option value="1">Веб-розробка</option>
                                <option value="2">Дизайн та Графіка</option>
                                <option value="3">Копірайтинг</option>
                                <option value="4">SEO та Маркетинг</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="budget" class="form-label fw-bold">Бюджет (₴) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">₴</span>
                                <input type="number" name="budget" id="budget" class="form-control bg-light" placeholder="1000" min="1" required>
                            </div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm">
                                Опублікувати проєкт
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <script src="/scripts/create_project.js"></script>
        </div>
    </div>
</div>