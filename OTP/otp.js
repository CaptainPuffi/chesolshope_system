document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.input');

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            const value = e.target.value;

            // Move to the next input field if a digit is entered
            if (value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            // Ensure only numeric input is allowed
            if (!/^\d$/.test(value)) {
                e.target.value = ''; // Clear invalid input
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace') {
                // Move to the previous input field on backspace if empty
                if (e.target.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            }
        });
    });

    // Auto-focus on the first input field
    inputs[0].focus();
});