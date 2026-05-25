// JS-скрипт для валідації та відправки форми через Fetch API
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#subscription-form');
    
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const emailInput = form.querySelector('input[type="email"]');
            const email = emailInput ? emailInput.value.trim() : '';
            
            if (!email) {
                alert('Будь ласка, введіть email!');
                return;
            }
            
            const formData = { email: email };
            
            try {
                const response = await fetch('subscriptions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                if (!response.ok) {
                    throw new Error('Помилка сервера');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message || 'Підписка успішно оформлена!');
                    form.reset();
                } else {
                    alert(result.message || 'Сталася помилка при підписці.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Не вдалося відправити запит. Перевірте з’єднання з сервером.');
            }
        });
    }
});