document.addEventListener('DOMContentLoaded', function() {
    const searchIcon = document.getElementById('searchIcon');
    const searchContainer = document.getElementById('searchContainer');
    const closeSearch = document.getElementById('closeSearch');
    const searchInput = document.querySelector('.search-container input');
    let searchTimeout;
    
    // Create search results dropdown
    const searchResultsDropdown = document.createElement('div');
    searchResultsDropdown.className = 'search-results-dropdown';
    searchResultsDropdown.style.display = 'none';
    searchContainer.appendChild(searchResultsDropdown);
    
    // Toggle search container when search icon is clicked
    searchIcon.addEventListener('click', function() {
        searchContainer.style.display = 'flex';
        searchInput.focus();
    });
    
    // Close search container when close icon is clicked
    closeSearch.addEventListener('click', function() {
        searchContainer.style.display = 'none';
        searchResultsDropdown.style.display = 'none';
        searchInput.value = '';
    });
    
    // Function to show the dropdown
    function showDropdown() {
        if (searchResultsDropdown.innerHTML !== '') {
            searchResultsDropdown.style.display = 'block';
        }
    }
    
    // Function to hide the dropdown
    function hideDropdown() {
        searchResultsDropdown.style.display = 'none';
    }
    
    // Function to perform search
    function performSearch(term) {
        if (term.length < 1) {
            searchResultsDropdown.innerHTML = '';
            hideDropdown();
            return;
        }
        
        // تحسين البحث ليكون أكثر دقة كلما زاد عدد الأحرف
        const useExactMatch = term.length >= 3; // استخدام البحث الدقيق إذا كان النص 3 أحرف أو أكثر
        
        fetch(`controllers/menu/search_products.php?query=${encodeURIComponent(term)}&exact=${useExactMatch}&length=${term.length}`)
            .then(response => {
                // Check if the response is OK before trying to parse JSON
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.text().then(text => {
                    try {
                        // Try to parse as JSON
                        return JSON.parse(text);
                    } catch (e) {
                        // If parsing fails, throw an error with the response text
                        console.error("Failed to parse JSON. Response was:", text);
                        throw new Error("Invalid JSON response from server");
                    }
                });
            })
            .then(data => {
                searchResultsDropdown.innerHTML = '';
                
                if (!Array.isArray(data) || data.length === 0) {
                    searchResultsDropdown.innerHTML =
                      '<div class="no-results">No Results Found</div>';
                    showDropdown();
                    return;
                }
                
                // Group results by category
                const groupedResults = {};
                data.forEach(item => {
                    const category = item.category_name || "other";
                    if (!groupedResults[category]) {
                        groupedResults[category] = [];
                    }
                    groupedResults[category].push(item);
                });
                
                // Create section headers and results
                for (const category in groupedResults) {
                    const sectionHeader = document.createElement('div');
                    sectionHeader.className = 'search-section-header';
                    sectionHeader.textContent = category;
                    searchResultsDropdown.appendChild(sectionHeader);
                    
                    groupedResults[category].forEach(result => {
                        const resultItem = document.createElement('div');
                        resultItem.className = 'search-result-item';
                        
                        // تحسين إبراز النص المطابق في اسم المنتج
                        const highlightedName = highlightMatchingText(result.Pname, term);
                        
                        // Create result item content with product image and details
                        resultItem.innerHTML = `
                            <div class="result-item-content">
                                <img src="${result.image_url}" alt="${result.Pname}">
                                <div class="result-details">
                                    <div class="result-title">${highlightedName}</div>
                                    <div class="result-price">$${result.price}</div>
                                </div>
                            </div>
                        `;
                        
                        // Add click event to navigate to search page with query
                        resultItem.addEventListener('click', () => {
                            window.location.href = `search.php?query=${encodeURIComponent(result.Pname)}`;
                        });
                        
                        searchResultsDropdown.appendChild(resultItem);
                    });
                }
                
                showDropdown();
            })
            .catch(error => {
                console.error('Search error:', error);
                searchResultsDropdown.innerHTML ='<div class="no-results">Error occurred while searching. Please try again later.</div>';
                showDropdown();
            });
    }
    
    function highlightMatchingText(text, searchTerm) {
        if (!searchTerm) return text;
        
        try {
            const escapedSearchTerm = searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`(${escapedSearchTerm})`, 'gi');
            return text.replace(regex, '<span class="highlight">$1</span>');
        } catch (e) {
            console.error('Error highlighting text:', e);
            return text;
        }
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
        if (this.value.trim().length >= 1) {
            showDropdown();
        }
    });
    
    // Hide dropdown when clicked outside
    document.addEventListener('click', function(event) {
        if (!searchContainer.contains(event.target) && event.target !== searchIcon) {
            hideDropdown();
        }
    });
    
    // Handle Enter key press to go to search page
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const term = this.value.trim();
            if (term.length >= 1) {
                window.location.href = `search.php?query=${encodeURIComponent(term)}`;
            }
        }
    });
});