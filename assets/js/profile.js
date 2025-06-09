document.getElementById('avatar-upload').addEventListener('change', function(e) {
const file = e.target.files[0];
if (file) {
    const reader = new FileReader();
    reader.onload = function(event) {
        document.getElementById('profile-picture-preview').src = event.target.result;
    };
    reader.readAsDataURL(file);
}
});


document.addEventListener('DOMContentLoaded', function() {
    // Profile picture preview
    const avatarUpload = document.getElementById('avatar-upload');
    const profilePicturePreview = document.getElementById('profile-picture-preview');
    
    if (avatarUpload && profilePicturePreview) {
        avatarUpload.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePicturePreview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
    
    // Tab navigation
    const navLinks = document.querySelectorAll('.account-nav a');
    const sections = document.querySelectorAll('.account-section');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links and sections
            navLinks.forEach(l => l.classList.remove('active'));
            sections.forEach(s => s.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Show corresponding section
            const targetId = this.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            if (targetSection) {
                targetSection.classList.add('active');
                // Update URL hash without page jump
                history.pushState(null, null, '#' + targetId);
            }
        });
    });
    
    // Check if URL has a hash and activate that tab
    const hash = window.location.hash.substring(1);
    if (hash) {
        const link = document.querySelector(`.account-nav a[data-target="${hash}"]`);
        if (link) {
            link.click();
        } else {
            // If hash doesn't match any tab, default to first tab
            const firstLink = document.querySelector('.account-nav a');
            if (firstLink) firstLink.click();
        }
    } else {
        // If no hash, default to first tab
        const firstLink = document.querySelector('.account-nav a');
        if (firstLink) firstLink.click();
    }
    
    // Add SweetAlert for cancel reservation buttons
    document.querySelectorAll('.cancel-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Cancel Reservation?',
                text: 'Are you sure you want to cancel this reservation?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
});



// Favorites section functionality
document.addEventListener('DOMContentLoaded', function() {
    // Load favorites when the page loads or when the favorites tab is selected
    const favoriteSection = document.getElementById('favorite');
    const favoritesContainer = document.getElementById('favorites-container');
    
    // Function to load favorites from server
    async function loadFavorites() {
    try {
        const response = await fetch('get_favorites.php');
        const data = await response.json();
        
        if (data.success && data.favorites.length > 0) {
        favoritesContainer.innerHTML = '';
        
        data.favorites.forEach(item => {
            const card = document.createElement('div');
            card.className = 'favorite-card';
            
            card.innerHTML = `
            <img src="${item.image_url}" alt="${item.product_name}" class="favorite-image">
            <h3>${item.product_name}</h3>
            <p class="price">$${parseFloat(item.price).toFixed(2)}</p>
            <button onclick="removeFavorite(${item.product_id}, this)" class="remove-btn">
                <i class="fas fa-trash"></i> Remove from Favorites
            </button>
            `;
            
            favoritesContainer.appendChild(card);
        });
        } else {
        favoritesContainer.innerHTML = `
            <p class="no-favorites">You don't have any favorite items yet.</p>
        `;
        }
    } catch (error) {
        console.error('Error loading favorites:', error);
        favoritesContainer.innerHTML = `
        <p class="error-message">Failed to load favorites. Please try again later.</p>
        `;
    }
    }
    
    // Function to remove a favorite
    window.removeFavorite = async function(productId, buttonElement) {
    try {
        // Disable button during request
        buttonElement.disabled = true;
        buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Removing...';
        
        const response = await fetch('controllers/buy/remove_from_favorites.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
        });
        
        const data = await response.json();
        
        if (data.success) {
        // Show success message
        Swal.fire({
            icon: 'success',
            title: 'Removed!',
            text: 'Item removed from your favorites.',
            timer: 1500,
            showConfirmButton: false
        });
        
        // Remove the item from the UI
        buttonElement.closest('.favorite-card').remove();
        
        // If no favorites left, show empty message
        if (favoritesContainer.children.length === 1 && 
            favoritesContainer.querySelector('.no-favorites')) {
            favoritesContainer.innerHTML = `
            <p class="no-favorites">You don't have any favorite items yet.</p>
            `;
        }
        } else {
        throw new Error(data.message || 'Failed to remove favorite');
        }
    } catch (error) {
        console.error('Error removing favorite:', error);
        Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Failed to remove item from favorites. Please try again.'
        });
    } finally {
        buttonElement.disabled = false;
        buttonElement.innerHTML = '<i class="fas fa-trash"></i> Remove from Favorites';
    }
    };
    
    // Event listener for tab switching
    const favoriteTabLink = document.querySelector('a[data-target="favorite"]');
    if (favoriteTabLink) {
    favoriteTabLink.addEventListener('click', function(e) {
        // Only load favorites if they haven't been loaded yet
        if (!favoriteSection.dataset.loaded) {
        loadFavorites();
        favoriteSection.dataset.loaded = 'true';
        }
    });
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // Add active class to clicked button and corresponding content
            button.classList.add('active');
            const tabId = button.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');

            // Load content based on tab
            if (tabId === 'favorites') {
                loadFavorites();
            } else if (tabId === 'reservations') {
                loadReservations();
            }
        });
    });

    // Load favorites function
    function loadFavorites() {
        const favoritesContainer = document.getElementById('favorites-container');
        
        fetch('controllers/menu/get_favorites.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.favorites.length === 0) {
                        favoritesContainer.innerHTML = '<p class="empty-message">You have no favorite items yet.</p>';
                        return;
                    }

                    let html = '<div class="favorites-grid">';
                    data.favorites.forEach(item => {
                        html += `
                            <div class="favorite-item">
                                <img src="${item.image_url}" alt="${item.Pname}">
                                <div class="favorite-details">
                                    <h3>${item.Pname}</h3>
                                    <p class="price">$${parseFloat(item.price).toFixed(2)}</p>
                                    <div class="favorite-actions">
                                        <button class="btn view-btn" onclick="window.location.href='menu.php?product=${item.product_id}'">View</button>
                                        <form class="favoriteForm">
                                            <input type="hidden" name="product_id" value="${item.product_id}">
                                            <button type="submit" class="btn remove-btn">
                                                <i class="fas fa-heart favIcon fa-solid"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    favoritesContainer.innerHTML = html;

                    // Add event listeners to favorite forms
                    document.querySelectorAll('.favoriteForm').forEach(form => {
                        form.addEventListener('submit', handleFavoriteSubmit);
                    });
                } else {
                    favoritesContainer.innerHTML = `<p class="error-message">${data.message || 'Error loading favorites'}</p>`;
                }
            })
            .catch(error => {
                console.error('Error loading favorites:', error);
                favoritesContainer.innerHTML = '<p class="error-message">Error loading favorites. Please try again later.</p>';
            });
    }

    // Handle favorite form submission
    function handleFavoriteSubmit(e) {
        e.preventDefault();
        const form = e.currentTarget;
        const productId = form.querySelector('input[name="product_id"]').value;
        const favIcon = form.querySelector('.favIcon');

        favIcon.classList.remove('fa-solid', 'fa-regular');
        favIcon.classList.add('fa-spin');

        fetch('controllers/menu/add_favorites.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                // Reload favorites after removing
                loadFavorites();
                
                Swal.fire({
                    title: "Success!",
                    text: "Removed from favorites",
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire("Error", "An error occurred. Please try again.", "error");
        });
    }

    // Load reservations function
    function loadReservations() {
        const reservationsContainer = document.getElementById('reservations-container');
        
        fetch('controllers/reservation/get_user_reservations.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.reservations.length === 0) {
                        reservationsContainer.innerHTML = '<p class="empty-message">You have no reservations yet.</p>';
                        return;
                    }

                    let html = '<div class="reservations-list">';
                    data.reservations.forEach(reservation => {
                        // Format date and time
                        const date = new Date(reservation.booking_date);
                        const formattedDate = date.toLocaleDateString('en-US', { 
                            weekday: 'long', 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        });
                        
                        // Format time
                        const timeParts = reservation.booking_time.split(':');
                        const hours = parseInt(timeParts[0]);
                        const minutes = timeParts[1];
                        const ampm = hours >= 12 ? 'PM' : 'AM';
                        const formattedHours = hours % 12 || 12;
                        const formattedTime = `${formattedHours}:${minutes} ${ampm}`;
                        
                        // Determine if reservation can be cancelled
                        const canCancel = reservation.booking_status !== 'Cancelled' && 
                                         reservation.booking_status !== 'Completed';
                        
                        // Determine status class for styling
                        let statusClass = '';
                        switch(reservation.booking_status) {
                            case 'Reserved':
                                statusClass = 'status-reserved';
                                break;
                            case 'Cancelled':
                                statusClass = 'status-cancelled';
                                break;
                            case 'Completed':
                                statusClass = 'status-completed';
                                break;
                            default:
                                statusClass = '';
                        }
                        
                        html += `
                            <div class="reservation-card">
                                <div class="reservation-header">
                                    <h3>Table #${reservation.table_number}</h3>
                                    <span class="reservation-status ${statusClass}">${reservation.booking_status}</span>
                                </div>
                                <div class="reservation-details">
                                    <p><i class="fas fa-calendar"></i> ${formattedDate}</p>
                                    <p><i class="fas fa-clock"></i> ${formattedTime}</p>
                                    <p><i class="fas fa-users"></i> ${reservation.number_of_guests} guests</p>
                                </div>
                                <div class="reservation-actions">
                                    ${canCancel ? 
                                        `<button class="btn cancel-btn" data-id="${reservation.booking_id}">
                                            Cancel Reservation
                                        </button>` : 
                                        ''
                                    }
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    reservationsContainer.innerHTML = html;

                    // Add event listeners to cancel buttons
                    document.querySelectorAll('.cancel-btn').forEach(button => {
                        button.addEventListener('click', handleCancelReservation);
                    });
                } else {
                    reservationsContainer.innerHTML = `<p class="error-message">${data.message || 'Error loading reservations'}</p>`;
                }
            })
            .catch(error => {
                console.error('Error loading reservations:', error);
                reservationsContainer.innerHTML = '<p class="error-message">Error loading reservations. Please try again later.</p>';
            });
    }

    // Handle reservation cancellation
    function handleCancelReservation(e) {
        const bookingId = e.currentTarget.getAttribute('data-id');
        
        Swal.fire({
            title: 'Cancel Reservation?',
            text: 'Are you sure you want to cancel this reservation?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No, keep it'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('booking_id', bookingId);
                
                fetch('controllers/reservation/cancel_reservation.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Cancelled!',
                            text: data.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Reload reservations after cancellation
                        loadReservations();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'An error occurred while cancelling the reservation', 'error');
                });
            }
        });
    }

    // Check if URL has a hash and activate that tab
    const hash = window.location.hash.substring(1);
    if (hash) {
        const tabToActivate = document.querySelector(`.tab-btn[data-tab="${hash}"]`);
        if (tabToActivate) {
            tabToActivate.click();
        }
    } else {
        // Load favorites by default when the page loads
        loadFavorites();
    }
});