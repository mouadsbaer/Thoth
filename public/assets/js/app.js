document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.querySelector('input[type="password"]');
    if (!passwordInput) return;

    passwordInput.addEventListener('input', () => {
        const value = passwordInput.value;
        const isStrong = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(value);
        passwordInput.style.borderColor = isStrong ? '#16a34a' : '#dc2626';
    });
});
