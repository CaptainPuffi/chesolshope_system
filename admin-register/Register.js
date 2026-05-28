document.addEventListener("DOMContentLoaded", function () {
    const passwordField = document.getElementById("password");
    const confirmPasswordField = document.getElementById("cpassword");
    const passwordToggle = document.getElementById("togglePassword");
    const confirmPasswordToggle = document.getElementById("toggleCPassword");
    const passwordEyeIcon = document.getElementById("passwordEyeIcon");
    const confirmPasswordEyeIcon = document.getElementById("cpasswordEyeIcon");

    // Toggle Password Field Visibility
    passwordToggle.addEventListener("click", function () {
        if (passwordField.type === "password") {
            passwordField.type = "text";
            passwordEyeIcon.classList.replace("fa-eye-slash", "fa-eye");
        } else {
            passwordField.type = "password";
            passwordEyeIcon.classList.replace("fa-eye", "fa-eye-slash");
        }
    });

    // Toggle Confirm Password Field Visibility
    confirmPasswordToggle.addEventListener("click", function () {
        if (confirmPasswordField.type === "password") {
            confirmPasswordField.type = "text";
            confirmPasswordEyeIcon.classList.replace("fa-eye-slash", "fa-eye");
        } else {
            confirmPasswordField.type = "password";
            confirmPasswordEyeIcon.classList.replace("fa-eye", "fa-eye-slash");
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const passwordField = document.getElementById("password");
    const confirmPasswordField = document.getElementById("cpassword");

    passwordField.addEventListener("input", validatePassword);
    confirmPasswordField.addEventListener("input", validatePassword);

    function validatePassword() {
        const passwordValue = passwordField.value;
        const confirmPasswordValue = confirmPasswordField.value;

        // Limit input to 12 characters
        if (passwordValue.length > 12) {
            passwordField.value = passwordValue.slice(0, 12);
        }

        // Check for uppercase and number
        const hasUppercase = /[A-Z]/.test(passwordValue);
        const hasNumber = /[0-9]/.test(passwordValue);

        // Reset error states
        passwordField.classList.remove('input-error');
        confirmPasswordField.classList.remove('input-error');

        // Track if there are errors
        let hasError = false;

        // Validate password
        if (!hasUppercase || !hasNumber) {
            passwordField.setCustomValidity("Password must contain at least one uppercase letter and one number.");
            passwordField.classList.add('input-error'); // Add error class
            hasError = true; // Set error flag
        } else {
            passwordField.setCustomValidity(""); // Reset error
        }

        // Validate confirm password
        if (passwordValue !== confirmPasswordValue) {
            confirmPasswordField.setCustomValidity("Passwords do not match.");
            confirmPasswordField.classList.add('input-error'); // Add error class
            hasError = true; // Set error flag
        } else {
            confirmPasswordField.setCustomValidity(""); // Reset error
        }

        // Clear input for error fields only
        if (hasError) {
            if (passwordField.classList.contains('input-error')) {
                // If password has an error, keep confirm password field intact
                confirmPasswordField.value = confirmPasswordValue;
            } else {
                // If confirm password has an error, keep password field intact
                passwordField.value = passwordValue;
            }
        }
    }
});

// Wait for the DOM to fully load before running the script
document.addEventListener('DOMContentLoaded', function () {
    // Select the necessary DOM elements
    const profileImageInput = document.getElementById('profileImage');
    const profilePreview = document.getElementById('profilePreview');
    const placeholderIcon = document.getElementById('placeholderIcon');
    const setProfileBtn = document.querySelector('.set-profile-btn');

    // Event listener for file input change (when the user selects an image)
    profileImageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        
        if (file) {
            // Create a URL for the selected image
            const imageUrl = URL.createObjectURL(file);
            
            // Set the image preview to the selected image
            profilePreview.src = imageUrl;
            profilePreview.style.display = 'block'; // Make the preview visible
            
            // Hide the placeholder icon (user icon)
            placeholderIcon.style.display = 'none';
            
            // Enable the "Set Profile" button
            setProfileBtn.disabled = false;
        } else {
            // If no file is selected, reset the preview and show the placeholder icon
            profilePreview.style.display = 'none';
            placeholderIcon.style.display = 'block';
            
            // Disable the "Set Profile" button
            setProfileBtn.disabled = true;
        }
    });

    // Optional: Event listener for the "Set Profile" button (you can add further logic to handle profile setting here)
    setProfileBtn.addEventListener('click', function () {
        alert('Profile image has been set!');
        // You can add logic here to send the image to the server or save it in your application
    });
});




