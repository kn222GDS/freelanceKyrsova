<div class="container d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="card shadow border-0" style="max-width: 400px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold">З поверненням!</h3>
                <p class="text-muted small">Увійдіть у свій аккаунт FreelanceHub</p>
            </div>

            <div id="loginMessage" class="d-none alert py-2 small" role="alert"></div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="/index.php?route=auth/auth" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Email адреса</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 bg-light" id="email" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="loginPassword" class="form-label small fw-bold">Пароль</label>
                        <a href="#" class="small text-decoration-none">Забули?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 bg-light" id="loginPassword" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Запам'ятати мене</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm">
                    Увійти
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Ще не маєте аккаунту? <a href="/index.php?route=auth/register" class="text-primary fw-bold text-decoration-none">Зареєструватися</a></p>
            </div>
        </div>
    </div>
</div>

<script src="/scripts/auth.js"></script>