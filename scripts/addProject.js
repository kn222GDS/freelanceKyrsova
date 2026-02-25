document.addEventListener('DOMContentLoaded', () => {
    const projectForm = document.getElementById('createProjectForm');
    const msgDiv = document.getElementById('projectMessage');

    if (projectForm) {
        projectForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            msgDiv.className = 'alert alert-info d-block';
            msgDiv.textContent = 'Публікація проєкту...';

            const formData = new FormData(this);

            try {
                const response = await fetch('/index.php?route=project/create', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    // Успіх
                    msgDiv.className = 'alert alert-success d-block';
                    msgDiv.textContent = 'Проєкт успішно створено! Перехід в кабінет...';

                    setTimeout(() => {
                        window.location.href = '/index.php?route=cabinet/index';
                    }, 1000);
                } else {
                    msgDiv.className = 'alert alert-danger d-block';
                    msgDiv.textContent = result.message || 'Помилка при створенні проєкту.';
                }
            } catch (error) {
                console.error('Помилка:', error);
                msgDiv.className = 'alert alert-danger d-block';
                msgDiv.textContent = 'Сталася помилка зв\'язку із сервером.';
            }
        });
    }
});