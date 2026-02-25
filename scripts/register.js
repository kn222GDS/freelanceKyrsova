document.addEventListener('DOMContentLoaded', () => {
    const regForm = document.getElementById('registrationForm');

    if (regForm) {
        regForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('/index.php?route=auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert('Реєстрація успішна!');
                    window.location.href = '/index.php?route=main/index';
                } else {
                    alert('Помилка: ' + result.message);
                }
            } catch (error) {
                console.error('Помилка відправки:', error);
                alert('Сталася помилка на сервері');
            }
        });
    }
});