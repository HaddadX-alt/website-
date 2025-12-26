function changeGridColumns(columns, btn) {
    // Change grid-template-columns
    const productGrid = document.querySelector('.product-view');
    productGrid.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
    // Toggle the 'active' class 
    const gridButtons = document.querySelectorAll('.grid-btn');
    gridButtons.forEach(button => button.classList.toggle('active', button === btn));
    // Add classes based on the number of columns
    productGrid.classList.toggle('colGrid-3', columns === 3);
    productGrid.classList.toggle('colGrid-4', columns === 4);
    productGrid.classList.toggle('colGrid-5', columns === 5);
}
// Sort Alphabetically, A-Z and Z-A
document.getElementById('sortby').addEventListener('change', function () {
    const sortValue = this.value; // Get the selected value
    const productContainer = document.querySelector('.product-view'); // Product container
    const cards = Array.from(productContainer.getElementsByClassName('card')); // Get all product cards
    if (sortValue === '1') { // If value is '1' (A-Z sort)
        cards.sort((a, b) => {
            const titleA = a.querySelector('.card-title').textContent.trim().toUpperCase();
            const titleB = b.querySelector('.card-title').textContent.trim().toUpperCase();
            return titleA.localeCompare(titleB); // Compare titles
        });
    }
    else if (sortValue === "2") { // If value is '2' (Z-A sort)
        cards.sort((a, b) => {
            const titleA = a.querySelector(".card-title").innerText.toLowerCase();
            const titleB = b.querySelector(".card-title").innerText.toLowerCase();
            return titleB.localeCompare(titleA); // Compare titles in Z-A order
        });
    } 
    else if (sortValue === '3') { // Sort by price (low to high)
        cards.sort((a, b) => {
            const priceA = parseFloat(a.querySelector('.card-text').textContent); // Price of card A
            const priceB = parseFloat(b.querySelector('.card-text').textContent); // Price of card B
            return priceA - priceB; // Compare prices
        });
    } else if (sortValue === '4') { // Sort by price (high to low)
        cards.sort((a, b) => {
            const priceA = parseFloat(a.querySelector('.card-text').textContent);
            const priceB = parseFloat(b.querySelector('.card-text').textContent);
            return priceB - priceA; // Reverse comparison
        });
    }
    // Clear existing cards and append sorted new
    productContainer.innerHTML = '';
    cards.forEach(card => productContainer.appendChild(card));
});



