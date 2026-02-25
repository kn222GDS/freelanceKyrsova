document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');

    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const msgDiv = document.getElementById('loginMessage');
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('/index.php?route=auth/auth', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.status === 'success') {
                    msgDiv.className = 'alert alert-success d-block';
                    msgDiv.textContent = 'Успішний вхід! Завантаження...';

                    setTimeout(() => {
                        window.location.href = '/index.php?route=main/index';
                    }, 1000);
                } else {
                    msgDiv.className = 'alert alert-danger d-block';
                    msgDiv.textContent = result.message;

                    document.getElementById('loginPassword').value = '';
                }
            } catch (error) {
                console.error('Помилка авторизації:', error);
                msgDiv.className = 'alert alert-danger d-block';
                msgDiv.textContent = 'Сталася помилка зв\'язку із сервером. Спробуйте пізніше.';
            }
        });
    }
});