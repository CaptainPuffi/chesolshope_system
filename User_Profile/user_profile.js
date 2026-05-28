function openTab(event, section) {
    const contents = document.querySelectorAll(".content");
    const buttons = document.querySelectorAll(".profile-menu button");

    contents.forEach(content => content.classList.remove("active"));
    buttons.forEach(button => button.classList.remove("active"));

    document.getElementById(section).classList.add("active");
    event.target.classList.add("active");
}

function previewImage(event) {
    const output = document.getElementById("profile-preview");
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = () => URL.revokeObjectURL(output.src);
}

function openTab(event, section) {
    const contents = document.querySelectorAll(".content");
    const buttons = document.querySelectorAll(".profile-menu button");

    contents.forEach(content => content.classList.remove("active"));
    buttons.forEach(button => button.classList.remove("active"));

    document.getElementById(section).classList.add("active");
    event.target.classList.add("active");
}

function filterPurchases(event, category) {
    const items = document.querySelectorAll(".purchases-item");
    const buttons = document.querySelectorAll(".purchases-navbar button");

    buttons.forEach(button => button.classList.remove("active"));
    event.target.classList.add("active");

    items.forEach(item => {
        if (category === "all" || item.getAttribute("data-category") === category) {
            item.style.display = "flex";
        } else {
            item.style.display = "none";
        }
    });
}

function openTab(event, section) {
    const contents = document.querySelectorAll(".content");
    const buttons = document.querySelectorAll(".profile-menu button");
    contents.forEach(content => content.classList.remove("active"));
    buttons.forEach(button => button.classList.remove("active"));
    document.getElementById(section).classList.add("active");
    event.target.classList.add("active");
}

function filterPurchases(event, category) {
    const items = document.querySelectorAll(".purchases-item");
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    document.querySelectorAll(".purchases-navbar button").forEach(btn => btn.classList.remove("active"));
    event.target.classList.add("active");
}