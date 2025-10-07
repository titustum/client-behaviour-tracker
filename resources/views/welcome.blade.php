<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="CareTrack is a secure, user-friendly behaviour tracking tool built for Australian NDIS support workers. Simplify reporting, manage clients, and stay compliant.">
    <meta property="og:title" content="CareTrack – Behaviour Tracking for Australian Support Workers">
    <meta property="og:description"
        content="Streamline behaviour tracking and reporting for NDIS support staff across Australia.">
    <meta property="og:image" content="{{ asset('images/screenshot-dashboard.webp') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">


    <title>CareTrack – Behaviour Tracking for Australian Support Workers</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preload" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" as="style">


    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen">
    <!-- Navbar -->
    <header
        class="sticky top-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-primary-600 dark:text-primary-400">CareTrack</h1>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('filament.admin.auth.login') }}"
                    class="text-primary-600 dark:text-primary-400 font-medium hover:text-primary-700 dark:hover:text-primary-300 transition-colors px-3 py-2 rounded-md">Login</a>
                <a href="{{ route('filament.admin.auth.register') }}"
                    class="bg-primary-500 text-white px-4 py-2 rounded-md hover:bg-primary-600 transition-colors shadow-sm font-medium">Register</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-16 md:py-24 bg-gradient-to-br from-primary-50 to-white dark:from-gray-800 dark:to-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Text Content -->
                <div class="order-2 lg:order-1">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6 text-gray-900 dark:text-white leading-tight">
                        Streamline Daily Behaviour Tracking for <span
                            class="text-primary-600 dark:text-primary-400">NDIS Support Staff</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 leading-relaxed">
                        Every day, thousands of social workers and support staff across Australia complete behaviour
                        incident reports — often using paper or basic online forms.
                    </p>
                    <div
                        class="mb-8 p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-gray-700 dark:text-gray-300">
                            <strong class="text-primary-600 dark:text-primary-400">CareTrack</strong> is a simple,
                            secure app built for Australian support organisations.
                            Assign clients, submit reports, and export professional summaries — all in one place.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('filament.admin.auth.register') }}"
                            class="inline-flex items-center justify-center bg-primary-500 text-white px-6 py-3 rounded-md hover:bg-primary-600 transition-colors shadow-sm font-medium">
                            Start Using CareTrack
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#features"
                            class="inline-flex items-center justify-center border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 px-6 py-3 rounded-md hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors font-medium">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Dashboard Screenshot -->
                <div class="order-1 lg:order-2 relative">
                    <div
                        class="relative z-10 rounded-xl shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                        <!-- Placeholder for screenshot -->
                        <img src="{{ asset('images/screenshot-dashboard.webp') }}" alt="CareTrack dashboard screenshot"
                            loading="lazy">

                    </div>
                    <!-- Decorative elements -->
                    <div
                        class="absolute -top-4 -right-4 w-24 h-24 bg-primary-100 dark:bg-primary-900 rounded-full opacity-50">
                    </div>
                    <div
                        class="absolute -bottom-4 -left-4 w-16 h-16 bg-primary-200 dark:bg-primary-800 rounded-full opacity-50">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Designed for Australian Care Providers
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">CareTrack simplifies the complex
                    process of behaviour tracking and reporting for support workers across Australia.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg border border-gray-100 dark:border-gray-700">
                    <div
                        class="w-12 h-12 rounded-lg bg-primary-100 dark:bg-primary-900 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary-600 dark:text-primary-400"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Client Management</h3>
                    <p class="text-gray-600 dark:text-gray-400">Easily assign and manage clients with secure access
                        controls and role-based permissions.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg border border-gray-100 dark:border-gray-700">
                    <div
                        class="w-12 h-12 rounded-lg bg-primary-100 dark:bg-primary-900 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary-600 dark:text-primary-400"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Digital Reporting</h3>
                    <p class="text-gray-600 dark:text-gray-400">Replace paper forms with intuitive digital reports that
                        save time and reduce errors.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg border border-gray-100 dark:border-gray-700">
                    <div
                        class="w-12 h-12 rounded-lg bg-primary-100 dark:bg-primary-900 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary-600 dark:text-primary-400"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Export & Analysis</h3>
                    <p class="text-gray-600 dark:text-gray-400">Generate professional summaries and export data for
                        analysis and compliance reporting.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Ready to streamline your reporting process?</h2>
            <p class="text-lg text-primary-100 mb-8 max-w-2xl mx-auto">Join hundreds of Australian support organisations
                using CareTrack to simplify behaviour tracking and reporting.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('filament.admin.auth.register') }}"
                    class="inline-flex items-center justify-center bg-white text-primary-600 px-6 py-3 rounded-md hover:bg-gray-100 transition-colors shadow-sm font-medium">
                    Get Started Today
                </a>
                <a href="/demo"
                    class="inline-flex items-center justify-center border border-white text-white px-6 py-3 rounded-md hover:bg-primary-600 transition-colors font-medium">
                    Request a Demo
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-50 dark:bg-gray-800 py-8 border-t border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-2 mb-4 md:mb-0">
                    <div class="w-6 h-6 rounded-full bg-primary-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-gray-900 dark:text-white">CareTrack</span>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400 text-center md:text-right">
                    &copy; 2025 CareTrack. Built for Australian care providers. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

</body>

</html>