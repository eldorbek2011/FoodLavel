// Get all segmented buttons
const segmentedBtns = document.querySelectorAll('.segmented-btn');

// Add click event to each button
segmentedBtns.forEach(button => {
    button.addEventListener('click', function() {
        // Remove active class from all buttons
        segmentedBtns.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        this.classList.add('active');
        
        // Optional: Add functionality based on which button is clicked
        if (this.textContent === 'To order') {
            console.log('To order clicked');
            // Add your "To order" functionality here
        } else if (this.textContent === 'Pizza-Menu') {
            console.log('Pizza-Menu clicked');
            // Add your "Pizza-Menu" functionality here
        }
    });
});

// Category filter functionality
const categoryButtons = document.querySelectorAll('.category-btn');
const pizzaCards = document.querySelectorAll('.pizza-card');

// Add click event to each category button
categoryButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons
        categoryButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');
        
        const category = button.textContent.trim().toLowerCase();
        
        // Filter pizza cards
        pizzaCards.forEach(card => {
            if (category === 'show all') {
                card.style.display = 'block';
            } else {
                const cardCategory = card.getAttribute('data-category');
                if (cardCategory && cardCategory.includes(category.toLowerCase())) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    });
});

// Size selector
document.querySelectorAll('.size-option').forEach(button => {
    button.addEventListener('click', function() {
        const parentCard = this.closest('.pizza-card');
        parentCard.querySelectorAll('.size-option').forEach(btn => {
            btn.classList.remove('active');
        });
        this.classList.add('active');
    });
});

// Quantity controls
document.querySelectorAll('.quantity-btn').forEach(button => {
    button.addEventListener('click', function() {
        const parentCard = this.closest('.pizza-card');
        const quantityElement = parentCard.querySelector('.quantity');
        const priceElement = parentCard.querySelector('.price');
        let quantity = parseInt(quantityElement.textContent);
        
        // Get the base price (price for 1 item)
        let basePriceText = priceElement.getAttribute('data-base-price');
        if (!basePriceText) {
            // If base price is not stored, extract it from the current price display
            // Handle format like "8,35$" - replace comma with dot and remove dollar sign
            basePriceText = priceElement.textContent.replace('$', '').replace(',', '.');
            // Store the base price for future calculations
            priceElement.setAttribute('data-base-price', basePriceText);
        }
        const basePrice = parseFloat(basePriceText);
        
        if (this.textContent === '+' && quantity < 20) {
            quantityElement.textContent = quantity + 1;
            // Update price based on new quantity
            const newPrice = basePrice * (quantity + 1);
            // Format price with comma as decimal separator and dollar sign at the end
            priceElement.textContent = newPrice.toFixed(2).replace('.', ',') + '$';
        } else if (this.textContent === '-' && quantity > 1) {
            quantityElement.textContent = quantity - 1;
            // Update price based on new quantity
            const newPrice = basePrice * (quantity - 1);
            // Format price with comma as decimal separator and dollar sign at the end
            priceElement.textContent = newPrice.toFixed(2).replace('.', ',') + '$';
        }
    });
});

// Cart dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const cartBtn = document.querySelector('.cart-btn');
    const cartDropdown = document.querySelector('.cart-dropdown');
    const closeCartBtn = document.querySelector('.close-cart');
    
    if (cartBtn && cartDropdown) {
        cartBtn.addEventListener('click', function(e) {
            e.preventDefault();
            cartDropdown.classList.toggle('show');
        });
        
        // Close dropdown when clicking close button
        if (closeCartBtn) {
            closeCartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                cartDropdown.classList.remove('show');
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!cartBtn.contains(e.target) && !cartDropdown.contains(e.target)) {
                cartDropdown.classList.remove('show');
            }
        });
    }
    
    // Language switcher functionality
    const languageSwitcher = document.querySelector('.language-switcher');
    const langBtn = document.querySelector('.lang-btn');
    const langDropdown = document.querySelector('.lang-dropdown');
    
    if (languageSwitcher && langBtn && langDropdown) {
        langBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            langDropdown.style.display = langDropdown.style.display === 'block' ? 'none' : 'block';
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!languageSwitcher.contains(e.target)) {
                langDropdown.style.display = 'none';
            }
        });
    }
    
    // Update cart count and total dynamically
    function updateCartDisplay() {
        // This function would fetch cart data from the server and update the display
        // For now, we'll just ensure the cart elements are properly styled
        const cartTotalAmount = document.querySelector('.cart-total-amount');
        if (cartTotalAmount) {
            // Ensure the total amount is properly formatted
            const totalText = cartTotalAmount.textContent;
            if (totalText && totalText !== '$0.00' && totalText !== '0000') {
                // Format the total properly if needed
                if (totalText.includes(',')) {
                    cartTotalAmount.textContent = '$' + totalText.replace(',', '.');
                }
            }
        }
    }
    
    // Call update function on page load
    updateCartDisplay();
});