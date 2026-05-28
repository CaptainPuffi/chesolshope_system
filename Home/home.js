document.addEventListener("DOMContentLoaded", () => {
    const searchBox = document.getElementById("search-box");
    const searchButton = document.getElementById("search-button");
    const productContainer = document.getElementById("product-container");
    const noResultsMessage = document.getElementById("no-results");
    const products = document.querySelectorAll(".box");
    const categoryButtons = document.querySelectorAll(".categories button");

    // Filter products by search
    const filterProducts = () => {
        const searchQuery = searchBox.value.trim().toLowerCase();
        let matchFound = false;

        products.forEach((product) => {
            const productName = product.querySelector(".product-name").textContent.toLowerCase();

            if (productName.includes(searchQuery)) {
                product.style.display = "block";
                matchFound = true;
            } else {
                product.style.display = "none";
            }
        });

        // Show or hide the "No results" message
        noResultsMessage.style.display = matchFound ? "none" : "block";
    };

    // Handle the search trigger by button click or "Enter" key
    const handleSearchTrigger = (e) => {
        e.preventDefault();  // Prevent form submission
        filterProducts();    // Perform product filtering
    };

    // Event listener for the search button
    searchButton.addEventListener("click", handleSearchTrigger);

    // Event listener for the "Enter" key in the search box
    searchBox.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            handleSearchTrigger(e);
        }
    });

    // Filter products by category
    const filterByCategory = (category) => {
        let matchFound = false;

        products.forEach((product) => {
            const productCategory = product.getAttribute("data-category");

            if (category === "All" || productCategory === category) {
                product.style.display = "block";
                matchFound = true;
            } else {
                product.style.display = "none";
            }
        });

        // Show or hide the "No results" message
        noResultsMessage.style.display = matchFound ? "none" : "block";

        // Highlight active category
        categoryButtons.forEach(button => button.classList.remove("active"));
        document.querySelector('[data-category = "${category}"]').classList.add("active");
    };

    // Event listeners for category buttons
    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const category = button.getAttribute("data-category");
            filterByCategory(category);
        });
    });
});