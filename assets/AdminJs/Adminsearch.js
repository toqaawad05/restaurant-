document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-search');
    const searchResultsDropdown = document.getElementById('searchResultsDropdown');
    let searchTimeout;

    // Function to show the dropdown
    function showDropdown() {
        searchResultsDropdown.style.display = 'block';
    }

    // Function to hide the dropdown
    function hideDropdown() {
        setTimeout(() => {
            searchResultsDropdown.style.display = 'none';
        }, 200);
    }

    // Function to perform search
    function performSearch(term) {
        if (term.length < 1) { // Changed from 2 to 1 to search from first letter
            searchResultsDropdown.innerHTML = '';
            hideDropdown();
            return;
        }

        fetch(`controllers/AdminControllers/search_admin.php?term=${encodeURIComponent(term)}`)
            .then(response => response.json())
            .then(data => {
                searchResultsDropdown.innerHTML = '';
                
                // Check if data is an array
                if (!Array.isArray(data)) {
                    // Handle error or convert to array if possible
                    if (data.error) {
                        searchResultsDropdown.innerHTML = `<div class="no-results">Error: ${data.error}</div>`;
                    } else {
                        // If it's an object but not an array, convert to array if possible
                        data = Object.values(data);
                    }
                }
                
                // Ensure data is an array before proceeding
                if (!Array.isArray(data)) {
                    searchResultsDropdown.innerHTML = '<div class="no-results">Invalid response format</div>';
                    showDropdown();
                    return;
                }
                
                if (data.length === 0) {
                    searchResultsDropdown.innerHTML = '<div class="no-results">No results found</div>';
                    showDropdown();
                    return;
                }

                // Group results by section
                const groupedResults = {};
                data.forEach(item => {
                    if (!groupedResults[item.section]) {
                        groupedResults[item.section] = [];
                    }
                    groupedResults[item.section].push(item);
                });

                // Create section headers and results
                for (const section in groupedResults) {
                    const sectionHeader = document.createElement('div');
                    sectionHeader.className = 'search-section-header';
                    sectionHeader.textContent = section.charAt(0).toUpperCase() + section.slice(1);
                    searchResultsDropdown.appendChild(sectionHeader);

                    groupedResults[section].forEach(result => {
                        const resultItem = document.createElement('div');
                        resultItem.className = 'search-result-item';
                        resultItem.innerHTML = `<span class="result-type">${result.type}</span> ${result.display_text}`;
                        
                        // Add hover effect directly to the element
                        resultItem.style.transition = 'background-color 0.2s ease';
                        
                        resultItem.addEventListener('click', () => {
                            // Navigate to the appropriate section
                            showSection(result.section);
                            
                            // Highlight the item if possible
                            setTimeout(() => {
                                let element = null;
                                
                                // Try different ID formats based on the section type
                                if (result.section === 'orders') {
                                    element = document.getElementById(`order-${result.id}`);
                                } else if (result.section === 'tableBookings') {
                                    element = document.getElementById(`booking-${result.id}`);
                                } else {
                                    element = document.getElementById(`${result.type.toLowerCase()}-${result.id}`);
                                }
                                
                                // If element not found, try alternative formats
                                if (!element) {
                                    // Try row-{id} format (common in tables)
                                    element = document.getElementById(`row-${result.id}`);
                                }
                                
                                // If still not found, try finding by data attribute
                                if (!element) {
                                    element = document.querySelector(`[data-id="${result.id}"]`);
                                }
                                
                                // If still not found, try finding by customer_id attribute (for customers section)
                                if (!element && result.section === 'customers') {
                                    element = document.querySelector(`tr[data-customer-id="${result.id}"]`);
                                }
                                
                                // If still not found, try finding by order_id or booking_id in table rows
                                if (!element) {
                                    // Look for td containing the ID with # prefix (common in order/booking tables)
                                    const cells = document.querySelectorAll('td');
                                    for (const cell of cells) {
                                        if (cell.textContent.trim() === `#${result.id}`) {
                                            element = cell.parentElement; // Get the row
                                            break;
                                        }
                                    }
                                }
                                
                                // If element found, highlight it
                                if (element) {
                                    element.classList.add('highlight-search');
                                    setTimeout(() => {
                                        element.classList.remove('highlight-search');
                                    }, 3000);
                                    element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                } else {
                                    console.log(`Element not found for ${result.type} with ID ${result.id}`);
                                }
                            }, 300);
                            
                            // Clear search
                            searchInput.value = '';
                            hideDropdown();
                        });
                        searchResultsDropdown.appendChild(resultItem);
                    });
                }
                
                showDropdown();
            })
            .catch(error => {
                console.error('Search error:', error);
                searchResultsDropdown.innerHTML = '<div class="no-results">Error performing search</div>';
                showDropdown();
            });
    }

    // Event listener for input changes
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const term = this.value.trim();
        
        searchTimeout = setTimeout(() => {
            performSearch(term);
        }, 300);
    });

    // Show dropdown when input is focused
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 1) { // Changed from 2 to 1
            showDropdown();
        }
    });

    // Hide dropdown when clicked outside
    document.addEventListener('click', function(event) {
        if (!searchInput.contains(event.target) && !searchResultsDropdown.contains(event.target)) {
            hideDropdown();
        }
    });
});

// Add this function to your existing search.js file
function addClickEffectToSearchResults() {
    const resultItems = document.querySelectorAll('.section-result-item');
    
    resultItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove the class from all items first
            resultItems.forEach(i => i.classList.remove('clicked'));
            
            // Add the class to the clicked item
            this.classList.add('clicked');
            
            // Optional: Remove the class after animation completes
            setTimeout(() => {
                this.classList.remove('clicked');
            }, 2000);
        });
    });
}
