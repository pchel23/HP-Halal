document.addEventListener('DOMContentLoaded', () => {
    const inputs = [...document.querySelectorAll('.code-input')];
    const form = document.getElementById('verifyForm');
    const fullCodeInput = document.getElementById('fullCodeInput');

    if (!form || !inputs.length) return;

    const updateHiddenCode = () => {
        fullCodeInput.value = inputs.map(input => input.value).join('');
    };

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '');
            updateHiddenCode();

            if (e.target.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, inputs.length);

            pasted.split('').forEach((char, i) => {
                if (inputs[i]) inputs[i].value = char;
            });
            updateHiddenCode();

            const nextFocus = Math.min(pasted.length, inputs.length - 1);
            inputs[nextFocus].focus();
        });
    });

    form.addEventListener('submit', (e) => {
        updateHiddenCode();
        if (fullCodeInput.value.length < inputs.length) {
            e.preventDefault();
            alert('Пожалуйста, введите все 5 цифр кода');
        }
    });
});
