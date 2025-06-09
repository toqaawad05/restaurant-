document.addEventListener('DOMContentLoaded', () => {
    // Initialize with all orders visible
    document.querySelectorAll('.order-card').forEach(order => {
        order.classList.remove('hidden');
    });
    
    // Check URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status) {
        filterOrders(status);
    }
    
    // Add debug log to check data-status attributes
    console.log("Order cards and their statuses:");
    document.querySelectorAll('.order-card').forEach(card => {
        console.log(card.dataset.status);
    });
});

function filterOrders(status) {
    console.log("Filtering by status:", status);
    
    // Update active tab
    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    const activeTab = document.querySelector(`.tab[data-tab-status="${status}"]`);
    if (activeTab) {
        activeTab.classList.add('active');
        console.log("Active tab set to:", status);
    } else {
        console.error("No tab found with data-tab-status:", status);
    }
    
    // Filter orders
    const orderCards = document.querySelectorAll('.order-card');
    console.log("Total order cards:", orderCards.length);
    
    let visibleCount = 0;
    orderCards.forEach(card => {
        console.log("Card status:", card.dataset.status, "Filtering by:", status);
        if (status === 'all' || card.dataset.status === status) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    console.log("Visible cards after filtering:", visibleCount);
}

function toggleOrderDetails(orderId) {
    const detailsSection = document.getElementById(`expanded-details-${orderId}`);
    
    // Toggle the expanded section
    if (detailsSection.classList.contains('active')) {
        detailsSection.classList.remove('active');
    } else {
        // Close all other expanded sections first
        document.querySelectorAll('.order-details-expanded').forEach(section => {
            section.classList.remove('active');
        });
        
        // Open the clicked one
        detailsSection.classList.add('active');
    }
}

function trackOrder(orderId) {
    window.location.href = `track-order.php?id=${orderId}`;
}
