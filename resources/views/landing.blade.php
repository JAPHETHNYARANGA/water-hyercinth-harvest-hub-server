<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLake Venture - Water Hyacinth Detection System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4caf50',
                        primaryDark: '#388e3c',
                        primaryLight: '#c8e6c9',
                        secondary: '#f3f4f6',
                        accent: '#10b981',
                        dark: '#1f2937',
                        light: '#f8fafc',
                        text: '#1f2937',
                        textLight: '#6b7280'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        .hero-pattern {
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .wave-divider {
            height: 50px;
            overflow: hidden;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4caf50 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white mr-2">
                    <i class="fas fa-water text-xl"></i>
                </div>
                <span class="text-xl font-bold text-primary">SmartLake</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="#problem" class="hover:text-primary transition-colors">Problem</a>
                <a href="#solution" class="hover:text-primary transition-colors">Solution</a>
                <a href="#how-it-works" class="hover:text-primary transition-colors">How It Works</a>
                <a href="#impact" class="hover:text-primary transition-colors">Impact</a>
            </div>
            <div class="flex space-x-4">
                <a href="/login" class="px-4 py-2 rounded-lg text-primary hover:bg-green-50 transition-colors">Login</a>
                <a href="/register" class="px-4 py-2 rounded-lg btn-primary text-white hover:shadow-md transition-all">Register</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-pattern pt-24 pb-20 text-white">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Combat Water Hyacinth Invasion with AI Technology</h1>
                <p class="text-xl mb-8 opacity-90">SmartLake Venture provides real-time monitoring and alerts for water hyacinth movement in Lake Victoria.</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="/register" class="px-6 py-3 bg-white text-primary rounded-lg font-semibold text-center hover:bg-green-50 transition-colors">
                        Get Started
                    </a>
                    <a href="#how-it-works" class="px-6 py-3 border-2 border-white text-white rounded-lg font-semibold text-center hover:bg-white hover:text-primary transition-colors">
                        Learn More
                    </a>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <div class="relative">
                    <div class="absolute -inset-6 bg-green-400 rounded-2xl rotate-3 opacity-20"></div>
                    <div class="relative bg-white rounded-2xl p-6 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1568052929333-9cb8c295eee1?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Lake Victoria" class="rounded-lg shadow-md">
                        <div class="mt-4 flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                                <span class="text-sm text-gray-600">Live Monitoring Active</span>
                            </div>
                            <span class="text-xs px-2 py-1 bg-green-100 text-primary rounded-full">Real-time Data</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-full">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V56.44Z" class="fill-gray-50"></path>
        </svg>
    </div>

    <!-- Problem Section -->
    <section id="problem" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 text-gray-800">The Problem with Water Hyacinth</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Lake Victoria continues to face challenges from water hyacinth invasion, which disrupts ecosystems and local economies.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-6 rounded-xl card-hover">
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center text-red-500 mb-4">
                        <i class="fas fa-ban text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Disrupts Fishing & Transport</h3>
                    <p class="text-gray-600">Blocks fishing and transport routes, making lake navigation difficult and dangerous.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl card-hover">
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center text-red-500 mb-4">
                        <i class="fas fa-fish text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Reduces Fish Stocks</h3>
                    <p class="text-gray-600">Deoxygenates water and reduces biodiversity, impacting fish populations and fishing yields.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl card-hover">
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center text-red-500 mb-4">
                        <i class="fas fa-money-bill-wave text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Economic Strain</h3>
                    <p class="text-gray-600">Creates financial hardship for communities relying on the lake for their livelihoods.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Solution Section -->
    <section id="solution" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 text-gray-800">Our Smart Solution</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">SmartLake Venture introduces a Water Hyacinth Movement Detection System to monitor and combat this invasion.</p>
            </div>
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <img src="https://images.unsplash.com/photo-1536697246787-1f7ae568d89a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Solution" class="rounded-xl shadow-lg">
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mr-4">
                                <i class="fas fa-satellite"></i>
                            </div>
                            <h3 class="text-xl font-semibold">Detect & Track Hyacinth Movement</h3>
                        </div>
                        <p class="text-gray-600">Using satellite imagery, sensors, and AI mapping to monitor shifting hyacinth mats in real time.</p>
                    </div>
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mr-4">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                            <h3 class="text-xl font-semibold">Transmit Data to Local Organizations</h3>
                        </div>
                        <p class="text-gray-600">Updates are automatically shared with community-based institutions, cooperatives, and authorities.</p>
                    </div>
                    <div>
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mr-4">
                                <i class="fas fa-bell"></i>
                            </div>
                            <h3 class="text-xl font-semibold">Inform Fishermen of Hyacinth Movement</h3>
                        </div>
                        <p class="text-gray-600">Organizations relay timely alerts to fishermen, enabling them to plan safer and more productive fishing activities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 text-gray-800">How It Works</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Our three-step process to detect, analyze, and alert about water hyacinth movement.</p>
            </div>
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/3 px-8 py-6 text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-6">
                        <i class="fas fa-satellite-dish text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">1. Data Capture</h3>
                    <p class="text-gray-600">Remote sensing and AI-powered analysis detect hyacinth spread and movement patterns. GIS-based dashboards visualize infestation zones.</p>
                </div>
                <div class="my-8 md:my-0">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="md:w-1/3 px-8 py-6 text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-6">
                        <i class="fas fa-broadcast-tower text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">2. Data Transmission</h3>
                    <p class="text-gray-600">Movement reports are sent directly to local organizations through an integrated system. Organizations receive real-time insights on lake areas at risk.</p>
                </div>
                <div class="my-8 md:my-0">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="md:w-1/3 px-8 py-6 text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-6">
                        <i class="fas fa-sms text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">3. Community Alerts</h3>
                    <p class="text-gray-600">Fishermen are notified about hyacinth drift patterns, helping them avoid blocked areas. Fishing cooperatives adapt operations and safety measures accordingly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gradient-to-r from-primary to-primaryDark text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="stat-number">98%</div>
                    <p class="text-xl mt-2">Detection Accuracy</p>
                </div>
                <div>
                    <div class="stat-number">5,000+</div>
                    <p class="text-xl mt-2">Fishermen Served</p>
                </div>
                <div>
                    <div class="stat-number">24/7</div>
                    <p class="text-xl mt-2">Real-time Monitoring</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4 text-gray-800">Our Impact</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Creating positive change for the environment, economy, and communities around Lake Victoria.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-green-500 card-hover">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-green-500 mb-6">
                        <i class="fas fa-leaf text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Environmental</h3>
                    <p class="text-gray-600">Improved water flow and better lake health through targeted hyacinth management.</p>
                </div>
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-green-500 card-hover">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-green-500 mb-6">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Economic</h3>
                    <p class="text-gray-600">Reduced fishing losses and increased safety for fishing communities, boosting local economies.</p>
                </div>
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-green-500 card-hover">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-green-500 mb-6">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Social</h3>
                    <p class="text-gray-600">Strengthened collaboration between technology providers, local organizations, and fishermen.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Make a Difference?</h2>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">Join SmartLake Venture today and help combat water hyacinth invasion in Lake Victoria.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="/register" class="px-8 py-3 btn-primary text-white rounded-lg font-semibold hover:shadow-md transition-all">
                    Get Started for Free
                </a>
                <a href="/login" class="px-8 py-3 border-2 border-primary text-primary rounded-lg font-semibold hover:bg-green-50 transition-colors">
                    Sign In to Your Account
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white mr-2">
                            <i class="fas fa-water text-xl"></i>
                        </div>
                        <span class="text-xl font-bold">SmartLake</span>
                    </div>
                    <p class="text-gray-400 mb-6">Using technology to protect Lake Victoria from water hyacinth invasion.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#problem" class="text-gray-400 hover:text-white">The Problem</a></li>
                        <li><a href="#solution" class="text-gray-400 hover:text-white">Our Solution</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-white">How It Works</a></li>
                        <li><a href="#impact" class="text-gray-400 hover:text-white">Impact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6">Resources</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white">Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">API</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Community</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-gray-400"></i>
                            <span class="text-gray-400">Lake Victoria, Kenya</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-3 text-gray-400"></i>
                            <span class="text-gray-400">info@smartlake.com</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone-alt mt-1 mr-3 text-gray-400"></i>
                            <span class="text-gray-400">+254 700 123 456</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2023 SmartLake Venture. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple check if user is logged in (this would be replaced with actual auth check)
        const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
        
        if (isLoggedIn) {
            // Change CTA buttons for logged in users
            document.querySelectorAll('a[href="/register"]').forEach(link => {
                link.textContent = 'View Dashboard';
                link.href = '/dashboard';
            });
            
            document.querySelectorAll('a[href="/login"]').forEach(link => {
                link.textContent = 'View Reports';
                link.href = '/reports';
            });
        }
    </script>
</body>
</html>