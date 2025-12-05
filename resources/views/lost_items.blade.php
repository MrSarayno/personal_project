<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foundly - Lost Items</title>
    <link rel="icon" type="image/png" href="{{ asset('image/Foundly-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <script src="{{ asset('tailwind.js') }}"></script>
    <script src="{{ asset('userdropdown.js') }}"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'dark-blue': '#1e3a8a',
                        'accent-blue': '#3b82f6',
                        'teal': '#14b8a6'
                    },
                    screens: {
                        'mobile815': '815px',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-200 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen relative overflow-x-hidden">

    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 shadow-md border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('homepage') }}">
                        <img src="{{ asset('image/Foundly.png') }}" alt="Foundly Logo" class="h-20"
                            style="filter:
                drop-shadow(-1px 0 white)
                drop-shadow(1px 0 white)
                drop-shadow(0 -1px white)
                drop-shadow(0 1px white)
                drop-shadow(-1px -1px white)
                drop-shadow(1px 1px white);">
                    </a>
                </div>

                <nav class="hidden mobile815:flex space-x-8">
                    <a href="{{ route('homepage') }}"
                        class="text-gray-700 dark:text-gray-200 hover:text-teal dark:hover:text-teal font-medium">HOME</a>
                    <a href="{{ route('lost_items') }}" class="text-teal dark:text-teal font-medium underline">LOST
                        ITEMS</a>
                    <a href="{{ route('found_items') }}"
                        class="text-gray-700 dark:text-gray-200 hover:text-teal dark:hover:text-teal font-medium">FOUND
                        ITEMS</a>
                </nav>

                <div class="flex items-center space-x-4 relative">
                    <div class="relative">
                        <button id="userMenuButton" onclick="toggleUserDropdown()"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:shadow-lg transition-shadow duration-200">
                            <i class="fa-solid fa-user text-white text-lg"></i>
                        </button>

                        <!-- User Dropdown -->
                        <div id="userDropdown"
                            class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-3 hidden z-[60]">

                            <!-- User Info -->
                            <div class="px-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                <p id="userName" class="text-base font-semibold text-gray-800 dark:text-gray-100">
                                    Loading...</p>
                                <p id="userEmail" class="text-sm text-gray-500 dark:text-gray-400">Loading...</p>
                            </div>

                            <!-- Menu Items -->
                            <a href="#"
                                class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
                                <i class="fa-solid fa-user w-5 mr-3"></i>
                                <span>View Profile</span>
                            </a>

                            <a href="#"
                                class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
                                <i class="fa-solid fa-file-alt w-5 mr-3"></i>
                                <span>My Reports</span>
                            </a>

                            <a href="#"
                                class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
                                <i class="fa-solid fa-bell text-gray-700 dark:text-gray-200 w-5 mr-3"></i>
                                <span>Notifications</span>
                            </a>

                            <a href="#"
                                class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
                                <i class="fa-solid fa-cog w-5 mr-3"></i>
                                <span>Account Settings</span>
                            </a>

                            <!-- Dark Mode Toggle -->
                            <div
                                class="flex items-center justify-between px-4 py-3 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors duration-150 border-b border-t border-gray-300 dark:border-gray-600">
                                <div class="flex items-center">
                                    <i class="fa-solid fa-sun text-gray-700 dark:text-gray-200 w-5 mr-3"
                                        id="darkModeIcon"></i>
                                    <span>Dark Mode</span>
                                </div>
                                <div class="relative w-12 h-6">
                                    <input type="checkbox" id="darkModeToggle" class="sr-only"
                                        onchange="toggleDarkMode()">
                                    <label for="darkModeToggle" class="cursor-pointer">
                                        <div id="toggleBg"
                                            class="absolute inset-0 w-12 h-6 bg-gray-300 rounded-full transition-colors duration-200">
                                        </div>
                                    </label>
                                    <div id="toggleCircle"
                                        class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform duration-200 pointer-events-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Logout -->
                            <button onclick="logout()"
                                class="w-full flex items-center px-4 py-3 text-red-400 hover:text-red-100 hover:bg-red-400 dark:hover:text-red-100 dark:hover:bg-red-500 transition-colors duration-150">
                                <i class="fa-solid fa-sign-out-alt w-5 mr-3"></i>
                                <span>Log Out</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 bg-gray-200 dark:bg-gray-900">
        <!-- Page Title -->
        <h1 class="text-4xl font-bold text-center text-dark-blue dark:text-accent-blue mb-8">LOST ITEMS</h1>

        <!-- Search and Filter Section -->
        <div
            class="sticky top-20 z-40 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 p-6 rounded-lg shadow-md mb-8 text-gray-800 dark:text-gray-200">
            <!-- Top Row: Date Range + Sort -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <!-- Date Range -->
                <div class="flex items-center flex-wrap gap-2">
                    <h2 class="text-md font-semibold text-gray-800 dark:text-gray-200 mr-2">Date Range:</h2>
                    <input type="date" id="dateFrom"
                        class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-green-300 focus:border-transparent transition-all duration-200"
                        title="From Date" style="width: 140px;">
                    <span class="text-gray-400 dark:text-gray-500 text-sm">to</span>
                    <input type="date" id="dateTo"
                        class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-green-300 focus:border-transparent transition-all duration-200"
                        title="To Date" style="width: 140px;">
                    <button
                        class="px-3 py-1.5 bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-sm"
                        id="clearDateRange">
                        Clear
                    </button>
                </div>

                <!-- Sort -->
                <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-700 rounded-lg px-3 py-1.5">
                    <label for="dateSort" class="text-xs font-medium text-gray-600 dark:text-gray-300">Sort:</label>
                    <select id="dateSort"
                        class="border-0 bg-transparent dark:bg-gray-700 text-xs text-gray-700 dark:text-gray-200 focus:ring-1 focus:ring-green-300 focus:border-transparent rounded">
                        <option value="newest">Date: New → Old</option>
                        <option value="oldest">Date: Old → New</option>
                    </select>
                </div>
            </div>

            <!-- Search Row with Category & Location Inside -->
            <div class="relative w-full">
                <!-- Search Input -->
                <input type="text" id="searchInput" placeholder="Search lost items..."
                    class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg pl-8 pr-44 py-2 w-full text-sm focus:ring-2 focus:ring-green-300 focus:border-transparent transition-all duration-200">

                <!-- Search Icon -->
                <svg class="w-4 h-4 text-gray-400 dark:text-gray-300 absolute left-2.5 top-2.5" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>

                <!-- Dropdowns Inside Search -->
                <div class="absolute right-2 top-1 flex gap-2">
                    <!-- Category Filter -->
                    <select
                        class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-2 py-1 text-xs focus:ring-2 focus:ring-green-300 focus:border-transparent"
                        id="categoryFilter">
                        <option value="">All Categories</option>
                        <option value="electronics">Electronics</option>
                        <option value="clothing">Clothing</option>
                        <option value="accessories">Accessories</option>
                        <option value="documents">Documents</option>
                        <option value="other">Other</option>
                    </select>

                    <!-- Location Filter -->
                    <select
                        class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-2 py-1 text-xs focus:ring-2 focus:ring-green-300 focus:border-transparent"
                        id="locationFilter">
                        <option value="">All Locations</option>
                        <option value="campus">Campus</option>
                        <option value="library">Library</option>
                        <option value="cafeteria">Cafeteria</option>
                        <option value="parking">Parking</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Items Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-fr" id="itemsGrid">
            <!-- Item Cards will be dynamically inserted here -->
        </div>
    </main>

    <!-- Mobile Navigation -->
    <div
        class="mobile815:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 shadow-lg border-t border-gray-200 dark:border-gray-700 z-50">
        <div class="flex justify-around py-3">
            <a href="{{ route('homepage') }}"
                class="flex flex-col items-center py-2 px-4  text-gray-600 dark:text-gray-300 hover:text-teal dark:hover:text-teal">
                <i class="fa-solid fa-house text-lg"></i>
                <span class="text-xs mt-1 font-medium">HOME</span>
            </a>
            <a href="{{ route('lost_items') }}"
                class="flex flex-col items-center py-2 px-4  text-red-600 dark:text-red-400">
                <i class="fas fa-question-circle text-lg"></i>
                <span class="text-xs mt-1 font-medium">LOST</span>
            </a>
            <a href="{{ route('found_items') }}"
                class="flex flex-col items-center py-2 px-4 text-gray-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400">
                <i class="fas fa-check-circle text-lg"></i>
                <span class="text-xs mt-1 font-medium">FOUND</span>
            </a>
        </div>
    </div>

    <script>
        // Dark Mode Toggle functions
        function toggleDarkMode() {
            const html = document.documentElement;
            const toggleCircle = document.getElementById('toggleCircle');
            const toggleBg = document.getElementById('toggleBg');
            const darkModeToggle = document.getElementById('darkModeToggle');

            if (darkModeToggle.checked) {
                html.classList.add('dark');
                toggleCircle.classList.add('translate-x-6');
                toggleBg.classList.replace('bg-teal', 'bg-gray-300');
                localStorage.theme = 'dark';
            } else {
                html.classList.remove('dark');
                toggleCircle.classList.remove('translate-x-6');
                toggleBg.classList.replace('bg-gray-300', 'bg-teal');
                localStorage.theme = 'light';
            }
        }

        // On load, apply saved theme + circle position
        const toggleCircle = document.getElementById('toggleCircle');
        const toggleBg = document.getElementById('toggleBg');
        const darkModeToggle = document.getElementById('darkModeToggle');
        const toggleIcon = document.getElementById('darkModeIcon');

        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
            toggleCircle.classList.add('translate-x-6');
            toggleBg.classList.replace('bg-gray-300', 'bg-teal')
            darkModeToggle.checked = true;
        } else {
            document.documentElement.classList.remove('dark');
            toggleCircle.classList.remove('translate-x-6');
            toggleBg.classList.replace('bg-teal', 'gray-300');
            darkModeToggle.checked = false;
        }

        // Update icon state
        function updateIcon() {
            if (document.documentElement.classList.contains('dark')) {
                toggleIcon.classList.remove('fa-sun');
                toggleIcon.classList.add('fa-moon');
                toggleBg.classList.replace('bg-gray-300', 'bg-teal');
            } else {
                toggleIcon.classList.remove('fa-moon');
                toggleIcon.classList.add('fa-sun');
                toggleBg.classList.replace('bg-teal', 'bg-gray-300');
            }
        }
        updateIcon();

        // Toggle button action
        darkModeToggle.addEventListener('change', () => {
            toggleDarkMode();
            updateIcon();
        });

        function logout() {
            if (confirm('Are you sure you want to log out?')) {
                window.location.href = '{{ route('landing') }}';
                alert('Logged out successfully!');
            }
        }

        // Get all filter and sort elements
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const locationFilter = document.getElementById('locationFilter');
        const dateSort = document.getElementById('dateSort');
        const dateFrom = document.getElementById('dateFrom');
        const dateTo = document.getElementById('dateTo');
        const clearDateRange = document.getElementById('clearDateRange');
        const itemsGrid = document.getElementById('itemsGrid');
        let itemCards = [];

        // Function to format date for comparison
        function parseDate(dateString) {
            return new Date(dateString);
        }

        // Function to check if date is within range
        function isDateInRange(itemDate, fromDate, toDate) {
            const item = parseDate(itemDate);
            const from = fromDate ? parseDate(fromDate) : null;
            const to = toDate ? parseDate(toDate) : null;

            if (from && to) {
                return item >= from && item <= to;
            } else if (from) {
                return item >= from;
            } else if (to) {
                return item <= to;
            }
            return true;
        }

        // Function to sort items by date
        function sortItems() {
            const sortOrder = dateSort.value;

            itemCards.sort((a, b) => {
                const dateA = parseDate(a.dataset.date);
                const dateB = parseDate(b.dataset.date);

                if (sortOrder === 'newest') {
                    return dateB - dateA;
                } else {
                    return dateA - dateB;
                }
            });

            // Re-append sorted items to the grid
            itemCards.forEach(card => {
                itemsGrid.appendChild(card);
            });
        }

        // Function to filter and display items
        function filterAndSortItems() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedCategory = categoryFilter.value;
            const selectedLocation = locationFilter.value;
            const fromDate = dateFrom.value;
            const toDate = dateTo.value;

            // First sort the items
            sortItems();

            // Then filter them
            itemCards.forEach(card => {
                const title = card.querySelector('.font-semibold').textContent.toLowerCase();
                const description = card.querySelector('p').textContent.toLowerCase();
                const category = card.dataset.category;
                const location = card.dataset.location;
                const itemDate = card.dataset.date;

                const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
                const matchesCategory = !selectedCategory || category === selectedCategory;
                const matchesLocation = !selectedLocation || location === selectedLocation;
                const matchesDateRange = isDateInRange(itemDate, fromDate, toDate);

                if (matchesSearch && matchesCategory && matchesLocation && matchesDateRange) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Function to clear date range
        function clearDateRangeFilter() {
            dateFrom.value = '';
            dateTo.value = '';
            filterAndSortItems();
        }

        // Event listeners
        searchInput.addEventListener('input', filterAndSortItems);
        categoryFilter.addEventListener('change', filterAndSortItems);
        locationFilter.addEventListener('change', filterAndSortItems);
        dateSort.addEventListener('change', filterAndSortItems);
        dateFrom.addEventListener('change', filterAndSortItems);
        dateTo.addEventListener('change', filterAndSortItems);
        clearDateRange.addEventListener('click', clearDateRangeFilter);
    </script>

    <script>
        // Helper function to generate image display HTML
        function generateImageDisplay(images, category) {
            const iconMap = {
                'identification-cards': 'fas fa-id-card',
                'mobile-devices-gadgets': 'fas fa-mobile-alt',
                'bags-wallets-purses': 'fas fa-wallet',
                'keys-accessories': 'fas fa-key',
                'cash-valuables': 'fas fa-coins',
                'clothing-uniforms': 'fas fa-tshirt',
                'school-supplies': 'fas fa-book',
                'personal-items': 'fas fa-shopping-bag',
                'sports-equipment': 'fas fa-basketball-ball',
                'others': 'fas fa-question-circle'
            };

            if (!images || images.length === 0) {
                // No images - show icon placeholder
                const icon = iconMap[category] || 'fas fa-question-circle';
                return `<div class="w-full h-32 bg-gray-200 dark:bg-gray-700 rounded-lg mb-3 flex items-center justify-center">
                    <i class="${icon} text-4xl text-gray-400 dark:text-gray-300"></i>
                </div>`;
            }

            if (images.length === 1) {
                // Single image - full width
                return `<div class="w-full h-32 bg-gray-200 dark:bg-gray-700 rounded-lg mb-3 overflow-hidden">
                    <img src="${images[0]}" alt="Item image" class="w-full h-full object-cover">
                </div>`;
            }

            // Multiple images - carousel with indicators
            const carouselId = 'carousel-' + Date.now() + Math.random().toString(36).substr(2, 9);
            const imagesHtml = images.map((img, idx) =>
                `<div class="carousel-item ${idx === 0 ? '' : 'hidden'}" data-index="${idx}">
                    <img src="${img}" alt="Item image ${idx + 1}" class="w-full h-full object-cover">
                </div>`
            ).join('');

            const dotsHtml = images.map((_, idx) =>
                `<button class="carousel-dot w-2 h-2 rounded-full ${idx === 0 ? 'bg-white' : 'bg-white bg-opacity-50'}" data-index="${idx}"></button>`
            ).join('');

            return `<div id="${carouselId}" class="relative w-full h-32 bg-gray-200 dark:bg-gray-700 rounded-lg mb-3 overflow-hidden group">
                ${imagesHtml}
                ${images.length > 1 ? `
                                    <button class="carousel-prev absolute left-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center hover:bg-opacity-70">
                                        <i class="fas fa-chevron-left text-sm"></i>
                                    </button>
                                    <button class="carousel-next absolute right-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center hover:bg-opacity-70">
                                        <i class="fas fa-chevron-right text-sm"></i>
                                    </button>
                                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-2">
                                        ${dotsHtml}
                                    </div>
                                ` : ''}
            </div>
            <script>
                (function() {
                    const carousel = document.getElementById('${carouselId}');
                    if (!carousel) return;
                    
                    const items = carousel.querySelectorAll('.carousel-item');
                    const dots = carousel.querySelectorAll('.carousel-dot');
                    const prevBtn = carousel.querySelector('.carousel-prev');
                    const nextBtn = carousel.querySelector('.carousel-next');
                    let currentIndex = 0;
                    
                    function showSlide(index) {
                        items.forEach(item => item.classList.add('hidden'));
                        dots.forEach(dot => {
                            dot.classList.remove('bg-white');
                            dot.classList.add('bg-white', 'bg-opacity-50');
                        });
                        
                        items[index].classList.remove('hidden');
                        dots[index].classList.remove('bg-opacity-50');
                        dots[index].classList.add('bg-white');
                        currentIndex = index;
                    }
                    
                    if (prevBtn) {
                        prevBtn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const newIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                            showSlide(newIndex);
                        });
                    }
                    
                    if (nextBtn) {
                        nextBtn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const newIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                            showSlide(newIndex);
                        });
                    }
                    
                    dots.forEach((dot, idx) => {
                        dot.addEventListener('click', (e) => {
                            e.stopPropagation();
                            showSlide(idx);
                        });
                    });
                })();
            <\/script>`;
        }

        function loadLostItemReports() {
            const reports = JSON.parse(localStorage.getItem('foundlyReports')) || [];
            const lostReports = reports.filter(report => report.type === 'lost');
            const itemsGrid = document.getElementById('itemsGrid');

            lostReports.forEach(report => {
                const reportDate = new Date(report.reportDate).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });

                // Get user's full name
                const users = JSON.parse(localStorage.getItem('foundlyUsers')) || [];
                const reportUser = users.find(u => u.email === report.userEmail);
                const displayName = reportUser ? `${reportUser.firstName} ${reportUser.lastName}` : (report
                    .userName || 'Unknown User');

                const categoryMap = {
                    'identification-cards': 'documents',
                    'mobile-devices-gadgets': 'electronics',
                    'bags-wallets-purses': 'accessories',
                    'keys-accessories': 'accessories',
                    'cash-valuables': 'accessories',
                    'clothing-uniforms': 'clothing',
                    'school-supplies': 'other',
                    'personal-items': 'other',
                    'sports-equipment': 'other',
                    'others': 'other'
                };

                const card = document.createElement('div');
                card.className =
                    'bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden item-card h-96 flex flex-col';
                card.dataset.category = categoryMap[report.category] || 'other';
                card.dataset.location = 'campus';
                card.dataset.date = report.dateOfIncident;

                card.innerHTML = `
                <div class="p-4 flex flex-col h-full">
    <div class="flex items-center mb-3">
        <div class="w-10 h-10 bg-gray-700 dark:bg-gray-600 rounded-full flex items-center justify-center mr-3">
            <i class="fas fa-user text-white"></i>
        </div>
        <div>
            <div class="font-semibold text-gray-800 dark:text-gray-100">${displayName}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">${reportDate}</div>
        </div>
    </div>
    ${generateImageDisplay(report.images, report.category)}
    <div class="mb-2">
        <div class="font-semibold text-gray-800 dark:text-gray-100">${report.itemName}</div>
        <div class="text-sm text-gray-600 dark:text-gray-400">${report.location}</div>
    </div>
    <div class="text-sm text-gray-600 dark:text-gray-300 mb-3 line-clamp-2 break-words overflow-hidden" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; word-break: break-word;">${report.description}</div>
    <button onclick="alert('Contact ${displayName} at: ${report.phoneNumber}')" 
        class="w-full bg-blue-700 dark:bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors mt-auto">
        Contact
    </button>
</div>
            `;

                itemsGrid.insertBefore(card, itemsGrid.firstChild);
            });

            itemCards = Array.from(document.querySelectorAll('.item-card'));
            filterAndSortItems();
        }

        // Load reports when page loads
        loadLostItemReports();
    </script>
</body>

</html>
