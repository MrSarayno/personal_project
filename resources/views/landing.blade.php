<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foundly</title>
    <link rel="icon" type="image/png" href="{{ asset('image/Foundly-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <script src="{{ asset('tailwind.js') }}"></script>
    <script src="{{ asset('darkmode.js') }}"></script>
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
    <style>
        @keyframes slide-in {
            0% {
                transform: translateX(100%);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slide-out {
            0% {
                transform: translateX(0);
                opacity: 1;
            }

            100% {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease forwards;
        }

        .animate-slide-out {
            animation: slide-out 0.3s ease forwards;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50 font-sans lg:h-screen lg:overflow-hidden">
    <div class="flex flex-col lg:flex-row min-h-screen lg:h-full">

        <!-- Left column -->
        <div
            class="relative flex flex-col items-center justify-start text-white px-4 py-8 sm:px-6 sm:py-12 lg:px-16 lg:py-20 w-full lg:w-2/5">

            <!-- Background image -->
            <img src="{{ asset('image/background.jpg') }}" alt="Background"
                class="absolute inset-0 w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-black opacity-50"></div>

            <!-- Logo -->
            <div class="relative z-10 self-center lg:self-start -mt-6 sm:-mt-10 lg:-mt-24">
                <img src="{{ asset('image/Foundly.png') }}" alt="Foundly Logo"
                    class="h-44 sm:h-52 lg:h-60 w-auto mb-5 sm:mb-5 lg:mb-12"
                    style="filter:
                drop-shadow(-1px 0 white)
                drop-shadow(1px 0 white)
                drop-shadow(0 -1px white)
                drop-shadow(0 1px white)
                drop-shadow(-1px -1px white)
                drop-shadow(1px 1px white);">
            </div>


            <!-- Text content -->
            <div class="relative z-10 text-center space-y-3 px-2 lg:px-0 lg:-mt-8">
                <h1
                    class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-snug lg:leading-tight mb-6 sm:mb-10 lg:mb-8 text-white drop-shadow-md">
                    Lost something?<br>
                    Let's find it together!
                </h1>
                <p
                    class="text-sm sm:text-base lg:text-lg text-gray-100 leading-relaxed max-w-xs sm:max-w-sm lg:max-w-md mx-auto drop-shadow-sm">
                    Sign in or sign up to access our community-driven lost and found platform.
                </p>
                <p
                    class="text-sm sm:text-base lg:text-lg text-gray-100 leading-relaxed max-w-xs sm:max-w-sm lg:max-w-md mx-auto drop-shadow-sm">
                    You can assist fellow students in finding their lost items.
                </p>
            </div>
        </div>

        <!-- Right Column -->
        <div
            class="w-full lg:w-3/5 flex flex-col justify-center px-4 sm:px-8 lg:px-16 py-6 sm:py-8 lg:py-12 bg-white dark:bg-gray-800">

            <!-- Top right sign in / sign up toggle -->
            <div id="top-toggle" class="flex justify-end items-center mb-6 lg:mb-12">
                <span id="toggle-text"
                    class="inline-block text-gray-600 dark:text-gray-300 text-xs sm:text-sm text-right w-44">
                    Don't Have An Account?
                </span>
                <button id="toggle-btn"
                    class="ml-3 w-28 text-center px-4 sm:px-6 py-2 border border-dark-blue dark:border-blue-400 text-dark-blue dark:text-blue-400 rounded-lg hover:bg-dark-blue hover:text-white dark:hover:bg-blue-600 transition-colors duration-200 font-medium">
                    SIGN UP
                </button>
            </div>

            <!-- Forms container -->
            <div class="max-w-sm sm:max-w-md mx-auto w-full">

                <!-- Sign In Form -->
                <div id="signin-form">
                    <div class="text-center mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-blue dark:text-blue-400 mb-2">
                            WELCOME BACK
                        </h2>
                        <p class="text-gray-600 dark:text-gray-300 text-xs sm:text-sm lg:text-base">Sign in to continue.
                        </p>
                    </div>

                    <form id="loginForm" class="space-y-5 sm:space-y-6">
                        <div>
                            <label
                                class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">EMAIL
                                ADDRESS</label>
                            <input id="email" type="email" placeholder="Enter your email"
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700"
                                required>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label
                                    class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200">PASSWORD</label>
                                <a href="#" id="forgot-link"
                                    class="text-xs sm:text-sm text-accent-blue hover:underline">Forgot Password?</a>
                            </div>
                            <div class="relative">
                                <input id="password" type="password" placeholder="Enter your password"
                                    class="w-full pr-10 px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700"
                                    required>
                                <button type="button"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300 toggle-password">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3 sm:py-4 bg-dark-blue dark:bg-blue-600 text-white rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors duration-200 font-bold text-base sm:text-lg mt-6 sm:mt-8">
                            SIGN IN
                        </button>
                    </form>
                </div>

                <!-- Toast container -->
                <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-3"></div>

                <!-- Forgot Password Form -->
                <div id="forgot-form" class="hidden">
                    <button id="back-to-signin"
                        class="flex items-center text-dark-blue dark:text-blue-400 hover:underline mb-6">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Back
                    </button>

                    <!-- Step 1: Enter Email -->
                    <div id="forgotStep1" class="space-y-5 sm:space-y-6">
                        <div class="text-center mb-6 sm:mb-8">
                            <h2
                                class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-blue dark:text-blue-400 mb-2">
                                RESET PASSWORD</h2>
                            <p class="text-gray-600 dark:text-gray-300 text-xs sm:text-sm lg:text-base">Enter your
                                email to receive a verification code.</p>
                        </div>
                        <input id="forgot-email" type="email" placeholder="Enter your email"
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                        <button type="button" id="send-otp"
                            class="w-full py-3 sm:py-4 bg-dark-blue dark:bg-blue-600 text-white rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors duration-200 font-bold text-base sm:text-lg mt-6 sm:mt-8">
                            SEND OTP
                        </button>
                    </div>

                    <!-- Step 2: Enter OTP -->
                    <div id="forgotStep2" class="hidden space-y-5 sm:space-y-6">
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold text-dark-blue dark:text-blue-400 mb-2">Enter Verification
                                Code</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-300">We sent a 6-digit code to <span
                                    id="sent-email" class="font-semibold"></span></p>
                        </div>

                        <div id="otp-container" class="flex justify-between gap-2 max-w-xs mx-auto">
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="0" />
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="1" />
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="2" />
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="3" />
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="4" />
                            <input type="text" maxlength="1"
                                class="otp-input w-12 h-12 text-center border border-gray-300 dark:border-gray-600 rounded-lg text-lg font-bold focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none dark:bg-gray-700 dark:text-gray-100"
                                data-index="5" />
                        </div>

                        <button type="button" id="verify-otp"
                            class="w-full bg-dark-blue dark:bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-800 dark:hover:bg-blue-700 transition mt-4">
                            Verify OTP
                        </button>
                        <button type="button" id="resend-otp"
                            class="w-full text-sm text-accent-blue hover:underline">
                            Resend Code
                        </button>
                    </div>

                    <!-- Step 3: Reset Password -->
                    <div id="forgotStep3" class="hidden space-y-5 sm:space-y-6">
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold text-dark-blue dark:text-blue-400 mb-2">Set a New Password
                            </h2>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Enter your new password below.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">New
                                Password</label>
                            <div class="relative">
                                <input id="newPassword" type="password" placeholder="New Password"
                                    class="w-full pr-10 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <button type="button"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300 toggle-password">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Confirm
                                Password</label>
                            <div class="relative">
                                <input id="confirmPassword" type="password" placeholder="Confirm Password"
                                    class="w-full pr-10 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue outline-none text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <button type="button"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300 toggle-password">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <button type="button" id="reset-password"
                            class="w-full bg-dark-blue dark:bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-800 dark:hover:bg-blue-700 transition">
                            Reset Password
                        </button>
                    </div>
                </div>

                <!-- Sign Up Form -->
                <form id="signup-form" class="hidden">
                    <div class="text-center mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-blue dark:text-blue-400 mb-2">
                            SIGN UP TO FOUNDLY
                        </h2>
                        <p class="text-gray-600 dark:text-gray-300 text-xs sm:text-sm lg:text-base">Enter your details
                            below.</p>
                    </div>

                    <div id="signupStep1" class="space-y-5 sm:space-y-6">
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">First
                                    Name</label>
                                <input type="text" name="firstName" placeholder="Ex. Juan"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <p class="text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Last
                                    Name</label>
                                <input type="text" name="lastName" placeholder="Ex. Dela Cruz"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <p class="text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">EMAIL
                                ADDRESS</label>
                            <input type="email" name="email" placeholder="Ex. Juandelacruz@gmail.com"
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>
                        <div> 
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">
                                VERIFY EMAIL ADDRESS 
                            </label>
                            <div class="flex flex-col sm:flex-row sm:space-x-3 space-y-2 sm:space-y-0"> 
                                <input type="text" placeholder="Enter OTP code"
                                    class="flex-1 px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <button type="button" id="sendSignupOtp"
                                    class="px-4 sm:px-6 py-2 sm:py-3 bg-dark-blue dark:bg-blue-600 text-white rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors duration-200 font-medium text-sm sm:text-base">
                                    SEND OTP 
                                </button>
                            </div>
                        </div>

                        <button type="button" id="verifySignupOtp"
                            class="w-full py-3 sm:py-4 bg-dark-blue dark:bg-blue-600 text-white rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors duration-200 font-bold text-base sm:text-lg mt-6 sm:mt-8">
                            VERIFY & CONTINUE
                        </button>
                    </div>

                    <div id="signupStep2" class="hidden space-y-5 sm:space-y-6">
                        <div>
                            <label
                                class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">PASSWORD</label>
                            <div class="relative">
                                <input type="password" name="password" placeholder="Enter Password"
                                    class="w-full pr-10 px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <button type="button"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300 toggle-password">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div>
                            <label
                                class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">CONFIRM
                                PASSWORD</label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" placeholder="Confirm Password"
                                    class="w-full pr-10 px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-blue focus:border-accent-blue transition-colors duration-200 outline-none text-sm sm:text-base text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700">
                                <button type="button"
                                    class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-300 toggle-password">
                                    <i class="fa-solid fa-eye-slash"></i>
                                </button>
                            </div>
                            <p class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <button type="submit"
                            class="w-full py-3 sm:py-4 bg-dark-blue dark:bg-blue-600 text-white rounded-lg hover:bg-blue-800 dark:hover:bg-blue-700 transition-colors duration-200 font-bold text-base sm:text-lg mt-6 sm:mt-8">
                            SIGN UP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Global state
        let resetEmail = '';
        let sentOTP = '';

        const strongPasswordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/;
        const nameRegex = /^[A-Za-zÑñ\s]+$/;

        // ===== UTILITY FUNCTIONS =====
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Toast notification system
        function showToast(message, type = 'error') {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-600' : type === 'info' ? 'bg-blue-600' : 'bg-red-600';
            const icon = type === 'success' ? 'fa-circle-check' : type === 'info' ? 'fa-circle-info' : 'fa-circle-exclamation';

            toast.className = `flex items-center gap-2 ${bgColor} text-white px-4 py-3 rounded-lg shadow-lg animate-slide-in`;
            toast.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;

            document.getElementById('toast-container').appendChild(toast);

            setTimeout(() => {
                toast.classList.add('animate-slide-out');
                toast.addEventListener('animationend', () => toast.remove());
            }, 3000);
        }

        // Mock OTP sending (simulates backend API call)
        function sendOTPEmail(email) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    sentOTP = '090103';
                    console.log('OTP sent to', email, ':', sentOTP);
                    resolve(sentOTP);
                }, 1000);
            });
        }

        function setError(input, message) {
            const error = input.parentNode.querySelector("p");
            if (error) {
                error.textContent = message;
                error.classList.remove("hidden");
            }
            input.classList.add("border-red-500");
        }

        function clearError(input) {
            const error = input.parentNode.querySelector("p");
            if (error) error.classList.add("hidden");
            input.classList.remove("border-red-500");
        }

        // Form elements
        const toggleBtn = document.getElementById("toggle-btn");
        const toggleText = document.getElementById("toggle-text");
        const topToggle = document.getElementById("top-toggle");
        const signupForm = document.getElementById("signup-form");
        const signinForm = document.getElementById("signin-form");
        const forgotForm = document.getElementById("forgot-form");
        const forgotLink = document.getElementById("forgot-link");
        const backToSignin = document.getElementById("back-to-signin");

        const step1 = document.getElementById("forgotStep1");
        const step2 = document.getElementById("forgotStep2");
        const step3 = document.getElementById("forgotStep3");

        const signupStep1 = document.getElementById("signupStep1");
        const signupStep2 = document.getElementById("signupStep2");

        // Reset all forms and clear fields
        function resetAllForms() {
            document.querySelectorAll("form").forEach(f => f.reset());
            document.querySelectorAll("input[type='password']").forEach(input => input.type = "password");
            document.querySelectorAll(".toggle-password i").forEach(icon => {
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            });

            document.getElementById('forgot-email').value = '';
            document.querySelectorAll('.otp-input').forEach(input => input.value = '');
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';

            step1.classList.remove("hidden");
            step2.classList.add("hidden");
            step3.classList.add("hidden");
            signupStep1.classList.remove("hidden");
            signupStep2.classList.add("hidden");

            resetEmail = '';
            sentOTP = '';
        }

        // Toggle Sign In / Sign Up
        toggleBtn.addEventListener("click", () => {
            signupForm.classList.toggle("hidden");
            signinForm.classList.toggle("hidden");
            resetAllForms();

            if (signinForm.classList.contains("hidden")) {
                toggleText.innerText = "Already Have An Account?";
                toggleBtn.innerText = "SIGN IN";
            } else {
                toggleText.innerText = "Don't Have An Account?";
                toggleBtn.innerText = "SIGN UP";
            }
        });

        // ===== USER SESSION MANAGEMENT =====
        let mockUsers = JSON.parse(localStorage.getItem('foundlyUsers')) || [
            {
                email: 'mrsarayno@gmail.com',
                password: 'sarayno9103',
                firstName: 'Niño Francis',
                lastName: 'Sarayno'
            },
            {
                email: 'admin@example.com',
                password: 'adminpass',
                firstName: 'Admin',
                lastName: 'User'
            }
        ];

        function saveUsers() {
            localStorage.setItem('foundlyUsers', JSON.stringify(mockUsers));
        }

        function saveCurrentUser(email, firstName, lastName) {
            const currentUser = {
                email: email,
                firstName: firstName,
                lastName: lastName
            };
            localStorage.setItem('foundlyCurrentUser', JSON.stringify(currentUser));
        }

        function getCurrentUser() {
            const userData = localStorage.getItem('foundlyCurrentUser');
            return userData ? JSON.parse(userData) : null;
        }

        function logout() {
            localStorage.removeItem('foundlyCurrentUser');
            window.location.href = '/login';
        }

        // Save initial users if localStorage is empty
        if (!localStorage.getItem('foundlyUsers')) {
            saveUsers();
        }

        // ===== LOGIN HANDLER (FIXED - REMOVED DUPLICATE) =====
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!isValidEmail(email)) {
                showToast('Please enter a valid email address');
                return;
            }

            const user = mockUsers.find(u => u.email === email && u.password === password);

            if (user) {
                saveCurrentUser(user.email, user.firstName || 'User', user.lastName || '');
                showToast('Login successful!', 'success');
                setTimeout(() => {
                    window.location.href = '/homepage';
                }, 1000);
            } else {
                showToast('Invalid email or password');
            }
        });

        // Forgot Password flow
        forgotLink.addEventListener("click", (e) => {
            e.preventDefault();
            signinForm.classList.add("hidden");
            signupForm.classList.add("hidden");
            forgotForm.classList.remove("hidden");
            topToggle.classList.add("hidden");
            resetAllForms();
        });

        // Back to Sign In
        backToSignin.addEventListener("click", () => {
            forgotForm.classList.add("hidden");
            signinForm.classList.remove("hidden");
            topToggle.classList.remove("hidden");
            resetAllForms();
        });

        // Send OTP
        document.getElementById("send-otp").addEventListener("click", async () => {
            const email = document.getElementById('forgot-email').value.trim();

            if (!email) {
                showToast('Please enter your email address');
                return;
            }

            if (!isValidEmail(email)) {
                showToast('Please enter a valid email address');
                return;
            }

            resetEmail = email;

            const btn = document.getElementById('send-otp');
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'SENDING...';

            try {
                await sendOTPEmail(email);
                showToast('OTP sent successfully! Check your email.', 'success');
                document.getElementById('sent-email').innerText = email;
                step1.classList.add("hidden");
                step2.classList.remove("hidden");
                document.querySelector('.otp-input').focus();
            } catch {
                showToast('Failed to send OTP. Please try again.');
            } finally {
                btn.disabled = false;
                btn.innerText = originalText;
            }
        });

        // OTP Input handling
        const otpInputs = document.querySelectorAll('.otp-input');
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                if (!/^\d*$/.test(value)) {
                    e.target.value = '';
                    return;
                }
                if (value && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                    otpInputs[index - 1].value = '';
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').trim();
                if (!/^\d+$/.test(pastedData)) {
                    showToast('Please paste numbers only');
                    return;
                }
                const digits = pastedData.split('').slice(0, 6);
                digits.forEach((digit, i) => {
                    if (otpInputs[i]) otpInputs[i].value = digit;
                });
                const lastIndex = Math.min(digits.length, otpInputs.length - 1);
                otpInputs[lastIndex].focus();
            });
        });

        // Resend OTP
        document.getElementById("resend-otp").addEventListener("click", async () => {
            if (!resetEmail) {
                showToast('Email not found. Please start over.');
                return;
            }

            const btn = document.getElementById('resend-otp');
            btn.disabled = true;
            btn.innerText = 'Sending...';

            try {
                await sendOTPEmail(resetEmail);
                showToast('New OTP sent successfully!', 'info');
                otpInputs.forEach(input => input.value = '');
                otpInputs[0].focus();
            } catch {
                showToast('Failed to resend OTP. Please try again.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Resend Code';
            }
        });

        // Verify OTP
        document.getElementById("verify-otp").addEventListener("click", () => {
            const enteredOTP = Array.from(otpInputs).map(input => input.value).join('');

            if (enteredOTP.length !== 6) {
                showToast('Please enter the complete 6-digit code');
                return;
            }

            if (enteredOTP === sentOTP) {
                showToast('OTP verified successfully!', 'success');
                step2.classList.add("hidden");
                step3.classList.remove("hidden");
                document.getElementById('newPassword').focus();
            } else {
                showToast('Invalid OTP. Please try again.');
                otpInputs.forEach(input => input.value = '');
                otpInputs[0].focus();
            }
        });

        // Reset Password
        document.getElementById("reset-password").addEventListener("click", function(e) {
            e.preventDefault();

            const newPasswordInput = document.getElementById("newPassword");
            const confirmPasswordInput = document.getElementById("confirmPassword");

            [newPasswordInput, confirmPasswordInput].forEach(clearError);

            const newPassword = newPasswordInput.value.trim();
            const confirmPassword = confirmPasswordInput.value.trim();

            let valid = true;

            if (!newPassword) {
                setError(newPasswordInput, "Password is required");
                valid = false;
            } else if (!strongPasswordRegex.test(newPassword)) {
                setError(newPasswordInput, "Min 8 chars, upper, lower, and a number");
                valid = false;
            }

            if (!confirmPassword) {
                setError(confirmPasswordInput, "Please confirm password");
                valid = false;
            } else if (newPassword !== confirmPassword) {
                setError(confirmPasswordInput, "Passwords do not match");
                valid = false;
            }

            if (!valid) {
                showToast("Please fill a valid new password");
                return;
            }

            showToast("Password reset successfully!", "success");

            setTimeout(() => {
                forgotForm.classList.add("hidden");
                signinForm.classList.remove("hidden");
                topToggle.classList.remove("hidden");
                resetAllForms();
            }, 1500);
        });

        // ===== SIGN UP STEP 1: EMAIL + OTP VALIDATION =====
        document.getElementById("verifySignupOtp").addEventListener("click", () => {
            const firstNameInput = signupStep1.querySelector("input[name='firstName']");
            const lastNameInput = signupStep1.querySelector("input[name='lastName']");
            const emailInput = signupStep1.querySelector("input[name='email']");

            const firstName = firstNameInput.value.trim();
            const lastName = lastNameInput.value.trim();
            const email = emailInput.value.trim();

            [firstNameInput, lastNameInput, emailInput].forEach(clearError);

            if (!firstName) {
                showToast("First name is required");
                setError(firstNameInput, "Required");
                firstNameInput.focus();
                return;
            }
            if (!nameRegex.test(firstName)) {
                showToast("First name must contain letters only");
                setError(firstNameInput, "Letters only");
                firstNameInput.focus();
                return;
            }

            if (!lastName) {
                showToast("Last name is required");
                setError(lastNameInput, "Required");
                lastNameInput.focus();
                return;
            }
            if (!nameRegex.test(lastName)) {
                showToast("Last name must contain letters only");
                setError(lastNameInput, "Letters only");
                lastNameInput.focus();
                return;
            }

            if (!email) {
                showToast("Email address is required");
                setError(emailInput, "Required");
                emailInput.focus();
                return;
            }
            if (!isValidEmail(email)) {
                showToast("Please enter a valid email address");
                setError(emailInput, "Invalid format");
                emailInput.focus();
                return;
            }

            signupStep1.classList.add("hidden");
            signupStep2.classList.remove("hidden");
            showToast("Email verified successfully! Proceeding to create password...", "success");
        });

        // ===== SIGN UP STEP 2: PASSWORD CREATION =====
        document.getElementById("signup-form").addEventListener("submit", function(e) {
            e.preventDefault();

            const signupForm = this;
            const firstName = signupForm.firstName.value.trim();
            const lastName = signupForm.lastName.value.trim();
            const email = signupForm.email.value.trim();
            const password = signupForm.password.value;
            const confirmPassword = signupForm.password_confirmation.value;

            [signupForm.password, signupForm.password_confirmation].forEach(clearError);

            let valid = true;

            if (!password) {
                setError(signupForm.password, "Password is required");
                valid = false;
            } else if (!strongPasswordRegex.test(password)) {
                setError(signupForm.password, "Min 8 chars, upper, lower, and a number");
                valid = false;
            }

            if (!confirmPassword) {
                setError(signupForm.password_confirmation, "Please confirm password");
                valid = false;
            } else if (password !== confirmPassword) {
                setError(signupForm.password_confirmation, "Passwords do not match");
                valid = false;
            }

            if (!valid) {
                showToast("Please fill all the fields correctly");
                return;
            }

            if (mockUsers.find(u => u.email === email)) {
                showToast("Email already registered");
                return;
            }

            const newUser = {
                email: email,
                password: password,
                firstName: firstName,
                lastName: lastName
            };

            mockUsers.push(newUser);
            saveUsers();
            saveCurrentUser(email, firstName, lastName);

            showToast("Account created successfully!", "success");
            setTimeout(() => {
                window.location.href = '/homepage';
            }, 1000);
        });

        // Password visibility toggle
        document.querySelectorAll(".toggle-password").forEach(button => {
            button.addEventListener("click", () => {
                const input = button.previousElementSibling;
                const icon = button.querySelector("i");
                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                } else {
                    input.type = "password";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
            });
        });

        // Dark mode initialization
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>

</html>