function showSection(sectionId) {
  // Hide all sections
  document.querySelectorAll('.main-content > div').forEach(section => {
      section.style.display = 'none';
  });
  // Show the selected section
  document.getElementById(sectionId).style.display = 'block';
  
  // Update URL hash without page jump
  history.pushState(null, null, '#' + sectionId);
  
  // Update active nav link
  document.querySelectorAll('.nav-link').forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('onclick')?.includes(`'${sectionId}'`)) {
          link.classList.add('active');
      }
  });
}

// Show dashboard by default or section from URL hash
document.addEventListener('DOMContentLoaded', () => {
  // Check if URL has a hash and activate that section
  const hash = window.location.hash.substring(1);
  if (hash && document.getElementById(hash)) {
      showSection(hash);
  } else {
      // If no hash or invalid hash, default to dashboard
      showSection('dashboard');
  }
});


// ضعه في ملف admin.js أو داخل <script> في آخر الصفحة
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', function () {
      document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
      this.classList.add('active');
  });
});


const toggle = document.getElementById('toggleMode');
const body = document.body;

// استرجاع الحالة من localStorage
if (localStorage.getItem('darkMode') === 'enabled') {
    body.classList.add('dark');
}

toggle.addEventListener('click', () => {
    body.classList.toggle('dark');
    const isDark = body.classList.contains('dark');
    localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
    if(body.classList.contains('dark')) {
      toggleMode.querySelector('.mode-text').textContent = 'Light Mode';
    } else {
      toggleMode.querySelector('.mode-text').textContent = 'Dark Mode';
    }
});


function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}


// إغلاق المودال عند الضغط خارج المحتوى
window.onclick = function(event) {
  const modals = document.querySelectorAll('.modal');
  modals.forEach(function(modal) {
    if (event.target === modal) {
      modal.style.display = 'none';
      document.body.style.overflow = '';
    }
  });
};


// Enhanced search functionality with dropdown
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-search');
    const searchResultsDropdown = document.getElementById('searchResultsDropdown');
    
    if (!searchInput || !searchResultsDropdown) {
        console.log('Search elements not found in the DOM');
        return;
    }
    
    // Data categories for search results
    const dataCategories = {
        'customers': 'Customers',
        'categories': 'Categories',
        'products': 'Products',
        'orders': 'Orders',
        'tableBookings': 'Table Bookings'
    };
    
    // Add debug logging
    console.log('Search functionality initialized');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        console.log('Search term:', searchTerm);
        
        // Clear previous results
        searchResultsDropdown.innerHTML = '';
        
        // Hide dropdown if search is empty
        if (searchTerm === '') {
            searchResultsDropdown.style.display = 'none';
            
            // Show all rows in tables
            document.querySelectorAll('.main-content table tbody tr').forEach(row => {
                row.style.display = '';
            });
            return;
        }
        
        // Collect search results
        let results = [];
        let hasResults = false;
        
        // Search in all tables across sections
        Object.keys(dataCategories).forEach(sectionId => {
            const section = document.getElementById(sectionId);
            if (!section) {
                console.log(`Section not found: ${sectionId}`);
                return;
            }
            
            const tableRows = section.querySelectorAll('table tbody tr');
            console.log(`Searching in ${sectionId}, found ${tableRows.length} rows`);
            
            tableRows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchTerm)) {
                    // Get main data from the row (usually first or second cell)
                    const cells = row.querySelectorAll('td');
                    if (cells.length > 1) {
                        const mainText = cells[1].textContent.trim(); // Usually name or title
                        const secondaryText = cells.length > 2 ? cells[2].textContent.trim() : ''; // Additional info
                        
                        results.push({
                            title: mainText,
                            secondary: secondaryText,
                            category: dataCategories[sectionId],
                            sectionId: sectionId,
                            element: row
                        });
                        
                        hasResults = true;
                        console.log(`Match found in ${sectionId}: ${mainText}`);
                    }
                }
            });
        });
        
        // Also search in section titles and navigation links
        document.querySelectorAll('.nav-link').forEach(link => {
            const linkText = link.textContent.toLowerCase();
            if (linkText.includes(searchTerm)) {
                const sectionId = link.getAttribute('onclick')?.match(/showSection\('([^']+)'\)/)?.[1];
                if (sectionId && dataCategories[sectionId]) {
                    results.push({
                        title: dataCategories[sectionId],
                        secondary: 'Section',
                        category: 'Navigation',
                        sectionId: sectionId,
                        element: null
                    });
                    hasResults = true;
                    console.log(`Match found in navigation: ${dataCategories[sectionId]}`);
                }
            }
        });
        
        // Display results in dropdown
        if (hasResults) {
            // Group results by category
            const groupedResults = {};
            results.forEach(result => {
                if (!groupedResults[result.category]) {
                    groupedResults[result.category] = [];
                }
                groupedResults[result.category].push(result);
            });
            
            // Create dropdown items
            Object.keys(groupedResults).forEach(category => {
                // Add category header
                const categoryHeader = document.createElement('div');
                categoryHeader.className = 'search-result-category';
                categoryHeader.textContent = category;
                searchResultsDropdown.appendChild(categoryHeader);
                
                // Add items
                groupedResults[category].slice(0, 5).forEach(result => {
                    const resultItem = document.createElement('div');
                    resultItem.className = 'search-result-item';
                    
                    // Highlight matching text
                    const titleWithHighlight = result.title.replace(
                        new RegExp(searchTerm, 'gi'),
                        match => `<span class="highlight">${match}</span>`
                    );
                    
                    resultItem.innerHTML = `
                        <div class="result-title">${titleWithHighlight}</div>
                        <div class="result-category">${result.category}</div>
                    `;
                    
                    // Add click event to navigate to section and highlight row
                    resultItem.addEventListener('click', function() {
                        // Show the section
                        showSection(result.sectionId);
                        
                        // Update active nav link
                        document.querySelectorAll('.nav-link').forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('onclick')?.includes(result.sectionId)) {
                                link.classList.add('active');
                            }
                        });
                        
                        if (result.element) {
                            // Highlight and scroll to the row
                            const allRows = document.querySelectorAll('.main-content table tbody tr');
                            allRows.forEach(row => {
                                row.classList.remove('highlight-row');
                            });
                            
                            result.element.classList.add('highlight-row');
                            result.element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        
                        // Hide dropdown
                        searchResultsDropdown.style.display = 'none';
                        searchInput.value = ''; // Clear search input
                    });
                    
                    searchResultsDropdown.appendChild(resultItem);
                });
            });
            
            searchResultsDropdown.style.display = 'block';
        } else {
            // Show no results message
            const noResults = document.createElement('div');
            noResults.className = 'no-results-item';
            noResults.textContent = `No results found for "${searchTerm}"`;
            searchResultsDropdown.appendChild(noResults);
            searchResultsDropdown.style.display = 'block';
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!searchInput.contains(event.target) && !searchResultsDropdown.contains(event.target)) {
            searchResultsDropdown.style.display = 'none';
        }
    });
});
