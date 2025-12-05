function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }

// Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = document.getElementById('userMenuButton');

            if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Close dropdown when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.getElementById('userDropdown').classList.add('hidden');
            }
        });

// Get current logged-in user
function getCurrentUser() {
    const userData = localStorage.getItem('foundlyCurrentUser');
    return userData ? JSON.parse(userData) : null;
}

// Toggle dropdown visibility
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const button = document.getElementById('userMenuButton');
    
    if (!button.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});

// Logout function
function logout() {
    if (confirm('Are you sure you want to log out?')) {
        localStorage.removeItem('foundlyCurrentUser');
        window.location.href = '/'; // Update with your login route
    }
}

// Load user data on page load
document.addEventListener('DOMContentLoaded', function() {
    const currentUser = getCurrentUser();
    
    if (!currentUser) {
        // If no user is logged in, redirect to login
        window.location.href = '/';
        return;
    }
    
    // Update user dropdown with current user data
    const userNameElement = document.getElementById('userName');
    const userEmailElement = document.getElementById('userEmail');
    
    if (userNameElement) {
        userNameElement.textContent = `${currentUser.firstName} ${currentUser.lastName}`;
    }
    if (userEmailElement) {
        userEmailElement.textContent = currentUser.email;
    }
});

