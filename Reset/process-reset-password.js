document.querySelector("form").addEventListener("submit", async function(event) {
    event.preventDefault(); // Prevent form submission

    const formData = new FormData(this);
    const notifBox = document.getElementById("notifBox");

    try {
        const response = await fetch("process-reset-password.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();
        notifBox.textContent = result.message;
        
        // Success message styling
        if (result.status === "success") {
            notifBox.style.backgroundColor = "green";
            notifBox.style.padding = "10px";
            
            // Redirect to login after delay
            setTimeout(() => {
                window.location.href = "login.php";
            }, 2000);

        } else { // Error message styling
            notifBox.style.backgroundColor = "red";
            notifBox.style.padding = "10px";
        }
    } catch (error) {
        notifBox.textContent = "An error occurred. Please try again.";
        notifBox.style.backgroundColor = "red";
        notifBox.style.padding = "10px";
    }
});
