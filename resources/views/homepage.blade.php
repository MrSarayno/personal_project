<!DOCTYPE html>
<html lang="en" class="antialiased">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Foundly</title>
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
                    <a href="{{ route('homepage') }}" class="text-teal dark:text-teal font-medium underline">HOME</a>
                    <a href="{{ route('lost_items') }}"
                        class="text-gray-700 dark:text-gray-200 hover:text-teal dark:hover:text-teal font-medium">LOST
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
                            <div class="px-4 pb-3 border-b border-gray-200 dark:border-gray-700">
                                <p id="userName" class="text-base font-semibold text-gray-800 dark:text-gray-100">
                                    Loading...</p>
                                <p id="userEmail" class="text-sm text-gray-500 dark:text-gray-400">Loading...</p>
                            </div>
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col mobile815:flex-row items-center justify-between mb-10">
            <div class="mobile815:w-1/2 mobile815:pr-12">
                <h1 class="text-5xl lg:text-6xl font-bold text-dark-blue dark:text-accent-blue leading-tight mb-6">
                    Find &<br> Recover<br> With Ease
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 max-w-md">
                    Experience effortless recovery with our dedicated lost and found service.
                    <span class="text-teal font-medium">Connect, recover, and reunite</span> with what matters most.
                </p>
            </div>
            <div class="mobile815:w-1/2 flex flex-row mobile815:flex-col gap-2 mobile815:gap-4 mobile815:items-end">
                <button onclick="openLostModal()" class="flex-1 mobile815:flex-none mobile815:w-auto">
                    <div
                        class="w-full mobile815:w-48 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl shadow-md h-16 p-4 flex items-center justify-center text-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        LOST SOMETHING?
                    </div>
                </button>
                <button onclick="openFoundModal()" class="flex-1 mobile815:flex-none mobile815:w-auto">
                    <div
                        class="w-full mobile815:w-48 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow-md h-16 p-4 flex items-center justify-center text-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        FOUND SOMETHING?
                    </div>
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border-2 dark:border-gray-700 p-6 mb-16">
            <div class="flex justify-between flex-wrap text-center gap-4">
                <div class="flex-1 min-w-[120px]">
                    <div class="text-teal font-bold mb-2 text-[clamp(1.5rem,5vw,2.5rem)]">247</div>
                    <div class="text-gray-600 dark:text-gray-300 text-[clamp(0.875rem,2vw,1rem)]">Items Recovered</div>
                </div>
                <div class="flex-1 min-w-[120px]">
                    <div class="text-teal font-bold mb-2 text-[clamp(1.5rem,5vw,2.5rem)]">89</div>
                    <div class="text-gray-600 dark:text-gray-300 text-[clamp(0.875rem,2vw,1rem)]">Happy Reunions</div>
                </div>
                <div class="flex-1 min-w-[120px]">
                    <div class="text-teal font-bold mb-2 text-[clamp(1.5rem,5vw,2.5rem)]">156</div>
                    <div class="text-gray-600 dark:text-gray-300 text-[clamp(0.875rem,2vw,1rem)]">Active Users</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div>
            <h2 class="text-3xl font-bold text-dark-blue dark:text-accent-blue text-center mb-8">Recent Activity</h2>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border-2 dark:border-gray-700"></div>
        </div>
    </main>

    <!-- Lost Modal -->
    <div id="lostModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-lg w-full h-[80vh] flex flex-col">
            <div class="bg-red-600 dark:bg-red-700 text-white p-4 rounded-t-lg flex-shrink-0">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-bold">LOST PROPERTY FORM</h2>
                    <button onclick="closeLostModal()" class="text-white hover:text-gray-200">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-6 overflow-y-auto flex-1">
                <form class="space-y-4" id="lostForm">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ITEM NAME</label>
                        <input type="text" placeholder="Enter Item name..." name="itemName"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ITEM CATEGORY</label>
                            <select name="category"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                <option value="" hidden>Select a category</option>
                                <option value="identification-cards">Identification & Cards</option>
                                <option value="mobile-devices-gadgets">Mobile Devices & Gadgets</option>
                                <option value="bags-wallets-purses">Bags, Wallets & Purses</option>
                                <option value="keys-accessories">Keys & Accessories</option>
                                <option value="cash-valuables">Cash & Valuables</option>
                                <option value="clothing-uniforms">Clothing & Uniforms</option>
                                <option value="school-supplies">School Supplies</option>
                                <option value="personal-items">Personal Items</option>
                                <option value="sports-equipment">Sports Equipment</option>
                                <option value="others">Others / Miscellaneous</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PLACE OF INCIDENT</label>
                            <select name="placeOfIncident"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                <option value="" hidden>Select a place</option>
                                <option value="classroom">Classroom</option>
                                <option value="school-canteen">School Canteen</option>
                                <option value="library">Library</option>
                                <option value="gymnasium">Gymnasium</option>
                                <option value="faculty-office">Faculty Office/Staff Room</option>
                                <option value="corridor-hallway">Corridor/Hallway</option>
                                <option value="comfort-room">Comfort Room</option>
                                <option value="parking-area">Parking Area</option>
                                <option value="covered-court">Covered Court/Quadrangle</option>
                                <option value="school-entrance">School Entrance/Gate</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">LOCATION</label>
                        <input type="text" placeholder="Enter the location" name="location"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DATE OF INCIDENT</label>
                            <input type="date" name="dateOfIncident"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PHONE NUMBER</label>
                            <input type="tel" placeholder="Enter valid number..." name="phoneNumber"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">UPLOAD PHOTOS (IF AVAILABLE)</label>
                        <div id="upload-container-lost" class="flex flex-col gap-3">
                            <label id="upload-box-lost" for="file-upload-lost"
                                class="group border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-md p-6 text-center cursor-pointer flex flex-col items-center justify-center text-gray-500 dark:text-gray-400 hover:border-teal hover:dark:border-teal transition-colors duration-200">
                                <i class="fa-solid fa-upload text-gray-400 text-2xl mb-2 group-hover:text-teal transition-colors duration-200"></i>
                                <p class="text-sm group-hover:text-teal transition-colors duration-200">Click to upload Image</p>
                                <input id="file-upload-lost" type="file" class="hidden" multiple accept="image/*">
                            </label>
                            <div id="file-list-lost" class="flex flex-wrap gap-3"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DETAILED DESCRIPTION</label>
                        <textarea rows="4" placeholder="Enter detailed description" name="description"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"></textarea>
                    </div>
                </form>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 rounded-b-lg flex justify-end flex-shrink-0">
                <button type="button" onclick="handleLostItemSubmit(event)"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md font-semibold">Submit Report</button>
            </div>
        </div>
    </div>

    <!-- Found Modal -->
    <div id="foundModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-lg w-full h-[80vh] flex flex-col">
            <div class="bg-green-600 dark:bg-green-700 text-white p-4 rounded-t-lg flex-shrink-0">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-bold">FOUND PROPERTY FORM</h2>
                    <button onclick="closeFoundModal()" class="text-white hover:text-gray-200">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-6 overflow-y-auto flex-1">
                <form class="space-y-4" id="foundForm">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ITEM NAME</label>
                        <input type="text" placeholder="Enter Item name..." name="itemName"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ITEM CATEGORY</label>
                            <select name="category"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                <option value="" hidden>Select a category</option>
                                <option value="identification-cards">Identification & Cards</option>
                                <option value="mobile-devices-gadgets">Mobile Devices & Gadgets</option>
                                <option value="bags-wallets-purses">Bags, Wallets & Purses</option>
                                <option value="keys-accessories">Keys & Accessories</option>
                                <option value="cash-valuables">Cash & Valuables</option>
                                <option value="clothing-uniforms">Clothing & Uniforms</option>
                                <option value="school-supplies">School Supplies</option>
                                <option value="personal-items">Personal Items</option>
                                <option value="sports-equipment">Sports Equipment</option>
                                <option value="others">Others / Miscellaneous</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PLACE OF INCIDENT</label>
                            <select name="placeOfIncident"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                <option value="" hidden>Select a place</option>
                                <option value="classroom">Classroom</option>
                                <option value="school-canteen">School Canteen</option>
                                <option value="library">Library</option>
                                <option value="gymnasium">Gymnasium</option>
                                <option value="faculty-office">Faculty Office/Staff Room</option>
                                <option value="corridor-hallway">Corridor/Hallway</option>
                                <option value="comfort-room">Comfort Room</option>
                                <option value="parking-area">Parking Area</option>
                                <option value="covered-court">Covered Court/Quadrangle</option>
                                <option value="school-entrance">School Entrance/Gate</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">LOCATION</label>
                        <input type="text" placeholder="Enter the location" name="location"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DATE FOUND</label>
                            <input type="date" name="dateFound"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PHONE NUMBER</label>
                            <input type="tel" placeholder="Enter valid number..." name="phoneNumber"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">UPLOAD PHOTOS (IF AVAILABLE)</label>
                        <div id="upload-container-found" class="flex flex-col gap-3">
                            <label id="upload-box-found" for="file-upload-found"
                                class="group border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-md p-6 text-center cursor-pointer flex flex-col items-center justify-center text-gray-500 dark:text-gray-400 hover:border-teal hover:dark:border-teal transition-colors duration-200">
                                <i class="fa-solid fa-upload text-gray-400 text-2xl mb-2 group-hover:text-teal transition-colors duration-200"></i>
                                <p class="text-sm group-hover:text-teal transition-colors duration-200">Click to upload Image</p>
                                <input id="file-upload-found" type="file" class="hidden" multiple accept="image/*">
                            </label>
                            <div id="file-list-found" class="flex flex-wrap gap-3"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DETAILED DESCRIPTION</label>
                        <textarea rows="4" placeholder="Enter detailed description" name="description"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-teal focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"></textarea>
                    </div>
                </form>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 rounded-b-lg flex justify-end flex-shrink-0">
                <button type="button" onclick="handleFoundItemSubmit(event)"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-semibold">Submit Report</button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div
        class="mobile815:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 shadow-lg border-t border-gray-200 dark:border-gray-700 z-50">
        <div class="flex justify-around py-3">
            <a href="{{ route('homepage') }}" class="flex flex-col items-center py-2 px-4 text-teal dark:text-teal">
                <i class="fa-solid fa-house text-lg"></i>
                <span class="text-xs mt-1 font-medium">HOME</span>
            </a>
            <a href="{{ route('lost_items') }}"
                class="flex flex-col items-center py-2 px-4 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400">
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
        // Global storage for uploaded files
        window.lostUploadedFiles = [];
        window.foundUploadedFiles = [];

        // Modal functions
        function openLostModal() {
            document.getElementById('lostModal').classList.remove('hidden');
        }

        function closeLostModal() {
            document.getElementById('lostModal').classList.add('hidden');
        }

        function openFoundModal() {
            document.getElementById('foundModal').classList.remove('hidden');
        }

        function closeFoundModal() {
            document.getElementById('foundModal').classList.add('hidden');
        }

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

        // On load, apply saved theme
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
            document.getElementById('toggleCircle').classList.add('translate-x-6');
            document.getElementById('toggleBg').classList.replace('bg-gray-300', 'bg-teal');
            document.getElementById('darkModeToggle').checked = true;
        }

        // Update icon state
        function updateIcon() {
            const toggleIcon = document.getElementById('darkModeIcon');
            const toggleBg = document.getElementById('toggleBg');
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

        document.getElementById('darkModeToggle').addEventListener('change', () => {
            toggleDarkMode();
            updateIcon();
        });

        function logout() {
            if (confirm('Are you sure you want to log out?')) {
                window.location.href = '{{ route('landing') }}';
                alert('Logged out successfully!');
            }
        }

        // File upload functionality
        function initFileUpload(fileInputId, fileListId, uploadBoxId, storageKey) {
            const fileInput = document.getElementById(fileInputId);
            const fileList = document.getElementById(fileListId);
            const uploadBox = document.getElementById(uploadBoxId);

            fileInput.addEventListener('change', () => {
                const files = Array.from(fileInput.files);
                files.forEach(file => {
                    if (!window[storageKey].some(f => f.name === file.name && f.size === file.size)) {
                        window[storageKey].push(file);
                    }
                });
                renderFiles();
                fileInput.value = '';
            });

            function renderFiles() {
                fileList.innerHTML = '';

                if (window[storageKey].length === 0) {
                    uploadBox.classList.remove('hidden');
                } else {
                    uploadBox.classList.add('hidden');
                }

                window[storageKey].forEach((file, index) => {
                    const fileContainer = document.createElement('div');
                    fileContainer.className = "relative w-24 h-24 border rounded-md overflow-hidden bg-gray-100 dark:bg-gray-700";

                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = "object-cover w-full h-full";

                    const removeBtn = document.createElement('button');
                    removeBtn.innerHTML = '✕';
                    removeBtn.className = "absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-700";
                    removeBtn.addEventListener('click', () => {
                        window[storageKey].splice(index, 1);
                        renderFiles();
                    });

                    fileContainer.appendChild(img);
                    fileContainer.appendChild(removeBtn);
                    fileList.appendChild(fileContainer);
                });

                if (window[storageKey].length > 0) {
                    const addMoreBtn = document.createElement('label');
                    addMoreBtn.className = "w-24 h-24 flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-md cursor-pointer text-3xl text-gray-400 hover:text-teal hover:border-teal hover:dark:text-teal hover:dark:border-teal transition";
                    addMoreBtn.innerHTML = "+";
                    addMoreBtn.htmlFor = fileInputId;
                    fileList.appendChild(addMoreBtn);
                }
            }
        }

        // Initialize file uploads
        initFileUpload('file-upload-lost', 'file-list-lost', 'upload-box-lost', 'lostUploadedFiles');
        initFileUpload('file-upload-found', 'file-list-found', 'upload-box-found', 'foundUploadedFiles');

        // Handle Lost Item Form Submission
        function handleLostItemSubmit(event) {
            event.preventDefault();

            const form = document.getElementById('lostForm');
            const formData = new FormData(form);

            const itemName = formData.get('itemName').trim();
            const category = formData.get('category');
            const placeOfIncident = formData.get('placeOfIncident');
            const location = formData.get('location').trim();
            const dateOfIncident = formData.get('dateOfIncident');
            const phoneNumber = formData.get('phoneNumber').trim();
            const description = formData.get('description').trim();

            if (!itemName || !category || !placeOfIncident || !location || !dateOfIncident || !phoneNumber || !description) {
                alert('Please fill in all required fields');
                return;
            }

            // Get current user info - IMPROVED VERSION
            const users = JSON.parse(localStorage.getItem('foundlyUsers')) || [];
            const currentUserEmail = localStorage.getItem('currentUserEmail');
            
            console.log('Current Email:', currentUserEmail); // Debug
            console.log('All Users:', users); // Debug
            
            let userName = 'Unknown User';
            let userEmail = currentUserEmail || '';
            
            if (currentUserEmail) {
                const currentUser = users.find(u => u.email === currentUserEmail);
                if (currentUser) {
                    userName = `${currentUser.firstName} ${currentUser.lastName}`;
                    console.log('Found user:', userName); // Debug
                } else {
                    console.log('User not found in foundlyUsers'); // Debug
                }
            } else {
                console.log('No currentUserEmail in localStorage'); // Debug
            }

            // Convert uploaded files to base64
            const images = [];
            const promises = window.lostUploadedFiles.map(file => {
                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        images.push(e.target.result);
                        resolve();
                    };
                    reader.readAsDataURL(file);
                });
            });

            Promise.all(promises).then(() => {
                const report = {
                    id: Date.now(),
                    type: 'lost',
                    itemName,
                    category,
                    placeOfIncident,
                    location,
                    dateOfIncident,
                    phoneNumber,
                    description,
                    userName,
                    userEmail,
                    reportDate: new Date().toISOString(),
                    images: images
                };

                console.log('Saving report:', report); // Debug

                let reports = JSON.parse(localStorage.getItem('foundlyReports')) || [];
                reports.push(report);
                localStorage.setItem('foundlyReports', JSON.stringify(reports));

                alert('Lost item report submitted successfully!');
                form.reset();
                window.lostUploadedFiles = [];
                document.getElementById('file-list-lost').innerHTML = '';
                document.getElementById('upload-box-lost').classList.remove('hidden');
                closeLostModal();
                loadRecentActivity();
            });
        }

        // Handle Found Item Form Submission
        function handleFoundItemSubmit(event) {
            event.preventDefault();

            const form = document.getElementById('foundForm');
            const formData = new FormData(form);

            const itemName = formData.get('itemName').trim();
            const category = formData.get('category');
            const placeOfIncident = formData.get('placeOfIncident');
            const location = formData.get('location').trim();
            const dateFound = formData.get('dateFound');
            const phoneNumber = formData.get('phoneNumber').trim();
            const description = formData.get('description').trim();

            if (!itemName || !category || !placeOfIncident || !location || !dateFound || !phoneNumber || !description) {
                alert('Please fill in all required fields');
                return;
            }

            // Get current user info - IMPROVED VERSION
            const users = JSON.parse(localStorage.getItem('foundlyUsers')) || [];
            const currentUserEmail = localStorage.getItem('currentUserEmail');
            
            let userName = 'Unknown User';
            let userEmail = currentUserEmail || '';
            
            if (currentUserEmail) {
                const currentUser = users.find(u => u.email === currentUserEmail);
                if (currentUser) {
                    userName = `${currentUser.firstName} ${currentUser.lastName}`;
                }
            }

            // Convert uploaded files to base64
            const images = [];
            const promises = window.foundUploadedFiles.map(file => {
                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        images.push(e.target.result);
                        resolve();
                    };
                    reader.readAsDataURL(file);
                });
            });

            Promise.all(promises).then(() => {
                const report = {
                    id: Date.now(),
                    type: 'found',
                    itemName,
                    category,
                    placeOfIncident,
                    location,
                    dateFound,
                    phoneNumber,
                    description,
                    userName,
                    userEmail,
                    reportDate: new Date().toISOString(),
                    images: images
                };

                let reports = JSON.parse(localStorage.getItem('foundlyReports')) || [];
                reports.push(report);
                localStorage.setItem('foundlyReports', JSON.stringify(reports));

                alert('Found item report submitted successfully!');
                form.reset();
                window.foundUploadedFiles = [];
                document.getElementById('file-list-found').innerHTML = '';
                document.getElementById('upload-box-found').classList.remove('hidden');
                closeFoundModal();
                loadRecentActivity();
            });
        }

        // Helper functions for recent activity
        function getTimeAgo(dateString) {
            const now = new Date();
            const reportDate = new Date(dateString);
            const diffMs = now - reportDate;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);

            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
            if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
            if (diffDays === 1) return '1 day ago';
            return `${diffDays} days ago`;
        }

        function getCategoryIcon(category) {
            const iconMap = {
                'identification-cards': 'fa-id-card',
                'mobile-devices-gadgets': 'fa-mobile-alt',
                'bags-wallets-purses': 'fa-wallet',
                'keys-accessories': 'fa-key',
                'cash-valuables': 'fa-coins',
                'clothing-uniforms': 'fa-tshirt',
                'school-supplies': 'fa-book',
                'personal-items': 'fa-user',
                'sports-equipment': 'fa-basketball-ball',
                'others': 'fa-question-circle'
            };
            return iconMap[category] || 'fa-question-circle';
        }

        // Load recent activity
        function loadRecentActivity() {
            const reports = JSON.parse(localStorage.getItem('foundlyReports')) || [];

            if (reports.length === 0) return;

            reports.sort((a, b) => new Date(b.reportDate) - new Date(a.reportDate));

            const headings = Array.from(document.querySelectorAll('h2'));
            const recentActivityHeading = headings.find(h => h.textContent.trim() === 'Recent Activity');

            if (!recentActivityHeading) return;

            let activityContainer = recentActivityHeading.nextElementSibling;

            if (!activityContainer || !activityContainer.classList.contains('bg-white')) {
                activityContainer = document.createElement('div');
                activityContainer.className = 'bg-white dark:bg-gray-800 rounded-lg shadow-sm border-2 dark:border-gray-700';
                recentActivityHeading.parentNode.insertBefore(activityContainer, recentActivityHeading.nextSibling);
            }

            const dynamicItems = activityContainer.querySelectorAll('[data-dynamic="true"]');
            dynamicItems.forEach(item => item.remove());

            const recentReports = reports.slice(0, 10);
            const firstChild = activityContainer.firstElementChild;

            recentReports.forEach(report => {
                const activityItem = document.createElement('div');
                activityItem.className = 'p-6 border-b border-gray-100 dark:border-gray-700';
                activityItem.setAttribute('data-dynamic', 'true');

                const icon = getCategoryIcon(report.category);
                const timeAgo = getTimeAgo(report.reportDate);
                const bgColor = report.type === 'found' ? 'bg-green-100 dark:bg-green-900' : 'bg-red-100 dark:bg-red-900';
                const iconColor = report.type === 'found' ? 'text-green-600' : 'text-red-600';
                const badgeColor = report.type === 'found' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200';
                const badgeText = report.type === 'found' ? 'FOUND' : 'LOST';

                activityItem.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 ${bgColor} rounded-full flex items-center justify-center">
                                <i class="fa-solid ${icon} ${iconColor}"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-800 dark:text-gray-200">${report.itemName}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">${report.location} • ${timeAgo}</div>
                            </div>
                        </div>
                        <span class="${badgeColor} px-2 py-1 rounded-full text-xs font-medium">${badgeText}</span>
                    </div>
                `;

                if (firstChild) {
                    activityContainer.insertBefore(activityItem, firstChild);
                } else {
                    activityContainer.appendChild(activityItem);
                }
            });
        }

        // Load recent activity on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Sync user session from login page
            const currentUser = JSON.parse(localStorage.getItem('foundlyCurrentUser'));
            if (currentUser && currentUser.email) {
                localStorage.setItem('currentUserEmail', currentUser.email);
                console.log('User session synced:', currentUser.email);
            }
            
            // Initialize default user if none exists (for testing without login)
            if (!localStorage.getItem('currentUserEmail')) {
                console.warn('No user logged in. Creating test user.');
                const defaultUser = {
                    firstName: 'John',
                    lastName: 'Doe',
                    email: 'john.doe@example.com'
                };
                
                let users = JSON.parse(localStorage.getItem('foundlyUsers')) || [];
                if (users.length === 0) {
                    users.push(defaultUser);
                    localStorage.setItem('foundlyUsers', JSON.stringify(users));
                }
                
                localStorage.setItem('currentUserEmail', defaultUser.email);
                localStorage.setItem('foundlyCurrentUser', JSON.stringify(defaultUser));
            }
            
            loadRecentActivity();
        });
    </script>
</body>
</html>