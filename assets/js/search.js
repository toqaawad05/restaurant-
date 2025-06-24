// Client-side sorting functionality
document.addEventListener('DOMContentLoaded', function() {
    const sortSelect = document.getElementById('sortSelect');
    const menuItems = document.querySelectorAll('.menu-item');
    const currentQuery = document.getElementById('currentQuery').value;
    
    // Update URL without reloading
    function updateUrlParams(sort) {
        const url = new URL(window.location);
        url.searchParams.set('sort', sort);
        window.history.pushState({}, '', url);
    }
    
    // Sort menu items based on price
    function sortItems(sortOrder) {
        // Convert NodeList to Array for sorting
        const itemsArray = Array.from(menuItems);
        const menuItemsContainer = document.querySelector('.menu-items');
        
        // Sort the array based on price
        itemsArray.sort((a, b) => {
            const priceA = parseFloat(a.querySelector('.curr_price').textContent);
            const priceB = parseFloat(b.querySelector('.curr_price').textContent);
            
            if (sortOrder === 'price_low_high') {
                return priceA - priceB;
            } else if (sortOrder === 'price_high_low') {
                return priceB - priceA;
            }
            
            // Default sorting (by original order)
            return 0;
        });
        
        // Clear the container
        menuItemsContainer.innerHTML = '';
        
        // Append sorted items back to the container
        itemsArray.forEach(item => {
            // Preserve the original opacity and transform for animation
            const originalOpacity = item.style.opacity;
            const originalTransform = item.style.transform;
            
            menuItemsContainer.appendChild(item);
            
            // Apply animation effect after sorting
            if (originalOpacity === '0') {
                // If item was not visible yet, keep it that way for scroll animation
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
            } else {
                // If item was already visible, keep it visible
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }
        });
        
        // Update URL parameters
        updateUrlParams(sortOrder);
    }
    
    // Add event listener to sort select
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            sortItems(this.value);
        });
    }
});