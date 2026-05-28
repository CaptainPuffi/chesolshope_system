// reset-password.js
document.getElementById("resetForm").addEventListener("submit", async function(event) {
    event.preventDefault(); // Prevent form submission

    const formData = new FormData(this);

    try {
        const response = await fetch("reset-password.php", {
            method: "POST",
            body: formData
        });
        
        const result = await response.json();
        
        const messageElement = document.getElementById("responseMessage");
        messageElement.textContent = result.message;
        messageElement.style.display = "block";
        messageElement.style.color = result.success ? "green" : "red";
        
    } catch (error) {
        console.error("Error:", error);
    }
});
