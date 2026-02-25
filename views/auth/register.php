<div class="container d-flex align-items-center justify-content-center py-5">
    <div class="card shadow-lg border-0" style="max-width: 500px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold">Створити аккаунт</h3>
                <p class="text-muted">Приєднуйтесь до спільноти професіоналів</p>
            </div>

            <form action="/index.php?route=auth/register" method="POST">

                <div class="row g-3 mb-4 text-center">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="client" value="client" checked autocomplete="off">
                        <label class="btn btn-outline-primary w-100 p-3 h-100 d-flex flex-column align-items-center justify-content-center rounded-4" for="client">
                            <i class="bi bi-briefcase fs-3 mb-2"></i>
                            <span class="small fw-bold">Я замовник</span>
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="freelancer" value="freelancer" autocomplete="off">
                        <label class="btn btn-outline-primary w-100 p-3 h-100 d-flex flex-column align-items-center justify-content-center rounded-4" for="freelancer">
                            <i class="bi bi-person-workspace fs-3 mb-2"></i>
                            <span class="small fw-bold">Я фрилансер</span>
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Ваше ім'я</label>
                    <input type="text" name="name" class="form-control bg-light" placeholder="Іван Іванов" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Email адреса</label>
                    <input type="email" name="email" class="form-control bg-light" placeholder="email@example.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Пароль</label>
                    <input type="password" name="password" class="form-control bg-light" placeholder="Мінімум 8 символів" required>
                    <div class="form-text small">Пароль має містити цифри та літери.</div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label small" for="terms">Я згоден з <a href="#">умовами сервісу</a></label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">
                    Створити безкоштовний аккаунт
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted">Вже маєте аккаунт? <a href="/index.php?route=auth/login" class="text-primary fw-bold text-decoration-none">Увійти</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Стилізація вибору ролі */
    .btn-check:checked + .btn-outline-primary {
        background-color: rgba(13, 110, 253, 0.1);
        border-width: 2px;
    }
</style>

<script src="/scripts/register.js"></script>