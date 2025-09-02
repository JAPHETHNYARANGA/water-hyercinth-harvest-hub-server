<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartLake Venture - Hyacinth Movement Detection System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                    },
                    fontFamily: {
                        heading: ['Poppins', 'sans-serif'],
                        body: ['Inter', 'sans-serif']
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
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .hero-pattern {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.9) 0%, rgba(56, 142, 60, 0.9) 100%), url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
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
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .track-pill {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            margin-right: 8px;
            margin-bottom: 8px;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .nav-link {
            position: relative;
            padding: 0.5rem 0;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4caf50, #10b981);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #4caf50, #10b981);
            border-radius: 3px;
        }
        .mobile-menu {
            transition: all 0.3s ease;
            transform: translateY(-100%);
        }
        .mobile-menu.open {
            transform: translateY(0);
        }
        @media (max-width: 768px) {
            .stat-number {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-body">
    <!-- Navigation -->
     <nav class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white mr-2 shadow-md">
                    <i class="fas fa-water text-xl"></i>
                </div>
                <span class="text-xl font-bold text-primary font-heading">SMARTLAKE VENTURE</span>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="hidden lg:flex space-x-8">
                <a href="#challenge" class="nav-link hover:text-primary transition-colors">Challenge</a>
                <a href="#solution" class="nav-link hover:text-primary transition-colors">Solution</a>
                <a href="#how-it-works" class="nav-link hover:text-primary transition-colors">How It Works</a>
                <a href="#impact" class="nav-link hover:text-primary transition-colors">Impact</a>
                <a href="#future" class="nav-link hover:text-primary transition-colors">Future</a>
            </div>
            
            <!-- Desktop Buttons -->
            <div class="hidden lg:flex space-x-4">
                <a href="/login" class="px-4 py-2 rounded-lg text-primary hover:bg-green-50 transition-colors">Login</a>
                <a href="#contact" class="px-4 py-2 rounded-lg bg-gradient-to-r from-primary to-primaryDark text-white hover:shadow-md transition-all">Contact Us</a>
            </div>
            
            <!-- Mobile menu button -->
            <button class="lg:hidden text-primary text-2xl" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div class="mobile-menu lg:hidden absolute top-full left-0 w-full bg-white shadow-lg z-40 py-4 px-6" id="mobile-menu">
            <div class="flex flex-col space-y-4">
                <a href="#challenge" class="py-2 px-4 rounded-lg hover:bg-green-50 text-gray-800 font-medium">Challenge</a>
                <a href="#solution" class="py-2 px-4 rounded-lg hover:bg-green-50 text-gray-800 font-medium">Solution</a>
                <a href="#how-it-works" class="py-2 px-4 rounded-lg hover:bg-green-50 text-gray-800 font-medium">How It Works</a>
                <a href="#impact" class="py-2 px-4 rounded-lg hover:bg-green-50 text-gray-800 font-medium">Impact</a>
                <a href="#future" class="py-2 px-4 rounded-lg hover:bg-green-50 text-gray-800 font-medium">Future</a>
                
                <div class="border-t border-gray-200 pt-4 mt-2">
                    <a href="/login" class="block py-2 px-4 rounded-lg text-primary hover:bg-green-50 mb-2 text-center font-medium">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu fixed top-0 left-0 w-full bg-white shadow-lg z-40 md:hidden py-4 px-6" id="mobile-menu">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white mr-2">
                    <i class="fas fa-water"></i>
                </div>
                <span class="text-lg font-bold text-primary font-heading">SMARTLAKE</span>
            </div>
            <button class="text-primary text-2xl" id="menu-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="flex flex-col space-y-4">
            <a href="#challenge" class="py-2 px-4 rounded-lg hover:bg-green-50">Challenge</a>
            <a href="#solution" class="py-2 px-4 rounded-lg hover:bg-green-50">Solution</a>
            <a href="#how-it-works" class="py-2 px-4 rounded-lg hover:bg-green-50">How It Works</a>
            <a href="#impact" class="py-2 px-4 rounded-lg hover:bg-green-50">Impact</a>
            <a href="#future" class="py-2 px-4 rounded-lg hover:bg-green-50">Future</a>
            <a href="/login" class="py-2 px-4 rounded-lg text-primary hover:bg-green-50">Login</a>
            <a href="#contact" class="py-2 px-4 rounded-lg btn-primary text-white text-center">Contact Us</a>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-pattern pt-32 pb-24 text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 font-heading leading-tight">Hyacinth Movement Detection System</h1>
            <p class="text-xl mb-8 opacity-90 max-w-3xl mx-auto">Smart Lake Ventures addresses the critical challenge of water hyacinth invasion in the Winam Gulf of Lake Victoria in Kenya.</p>
            
            <div class="flex flex-wrap justify-center gap-3 mb-10">
                <span class="track-pill"><i class="fas fa-satellite mr-2"></i> TRACK</span>
                <span class="track-pill"><i class="fas fa-chart-line mr-2"></i> ANALYSE</span>
                <span class="track-pill"><i class="fas fa-broadcast-tower mr-2"></i> TRANSMIT</span>
                <span class="track-pill"><i class="fas fa-bell mr-2"></i> ALERT</span>
            </div>
            
            <p class="text-lg mb-10 max-w-3xl mx-auto">This technology-driven solution monitors hyacinth movement in real time, transmits data to local organizations, and provides timely alerts to fishing communities, enabling them to navigate safely and maintain their livelihoods while contributing to the lake's environmental health.</p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#solution" class="px-8 py-4 bg-white text-primary rounded-lg font-semibold text-center hover:bg-green-50 transition-colors flex items-center justify-center">
                    Explore Solution <i class="fas fa-arrow-down ml-2"></i>
                </a>
                <a href="https://smartlake.teclesup.co.ke" class="px-8 py-4 border-2 border-white text-white rounded-lg font-semibold text-center hover:bg-white hover:text-primary transition-colors flex items-center justify-center">
                    Visit Our Platform <i class="fas fa-external-link-alt ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-full">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V56.44Z" class="fill-gray-50"></path>
        </svg>
    </div>

    <!-- Challenge Section -->
    <section id="challenge" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">The Challenge: Hyacinth Invasion</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Winam Gulf in Kenya is home to the largest invasive water hyacinth of Lake Victoria, among the three nations that share the water body.</p>
            </div>
            
            <div class="flex flex-col lg:flex-row items-center gap-10 mb-16">
                <div class="lg:w-1/2">
                    <img src="https://i.pinimg.com/736x/f6/3f/8e/f63f8e4cdbf39d37a8d3555a0bb1b895.jpg" 
                         alt="Water Hyacinth Invasion" class="rounded-xl shadow-lg w-full h-72 object-cover">
                </div>
                <div class="lg:w-1/2">
                    <p class="text-gray-700 mb-6 text-lg">Hyacinth leads to loss of biodiversity and aquatic life due to oxygen depletion in the water. The loss of the small pelagic fish leads to increased algal bloom that causes pollution of water and blocked waterways.</p>
                    
                    <div class="bg-gradient-to-r from-primaryLight to-green-100 p-6 rounded-xl border-l-4 border-primary shadow-sm mb-4">
                        <div class="text-4xl font-bold text-primary mb-2">5000Ha</div>
                        <p class="text-gray-700">of Hyacinth Cover</p>
                    </div>
                    
                    <p class="text-gray-600 text-sm">This represents approximately 1% of Kenya's Lake Victoria side.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <span class="track-pill bg-primaryLight text-primary border-primary"><i class="fas fa-satellite mr-2"></i> TRACK</span>
                <span class="track-pill bg-primaryLight text-primary border-primary"><i class="fas fa-chart-line mr-2"></i> ANALYSE</span>
                <span class="track-pill bg-primaryLight text-primary border-primary"><i class="fas fa-broadcast-tower mr-2"></i> TRANSMIT</span>
                <span class="track-pill bg-primaryLight text-primary border-primary"><i class="fas fa-bell mr-2"></i> ALERT</span>
            </div>
        </div>
    </section>

    <!-- Solution Section -->
    <section id="solution" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">Our Solution</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">A comprehensive system to track, analyze, and respond to hyacinth movement</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <div class="bg-white p-6 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                        <i class="fas fa-satellite text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 font-heading">Detection & Tracking</h3>
                    <p class="text-gray-600 text-sm">AI technology identifies water hyacinth mats through remote satellite sensing.</p>
                </div>
                
                <div class="bg-white p-6 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                        <i class="fas fa-brain text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 font-heading">AI Analysis</h3>
                    <p class="text-gray-600 text-sm">Advanced algorithms analyze images to detect hyacinth presence and movement patterns.</p>
                </div>
                
                <div class="bg-white p-6 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                        <i class="fas fa-broadcast-tower text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 font-heading">Data Transmission</h3>
                    <p class="text-gray-600 text-sm">Movement reports are automatically compiled and sent to relevant organizations.</p>
                </div>
                
                <div class="bg-white p-6 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                        <i class="fas fa-bell text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 font-heading">Alerts</h3>
                    <p class="text-gray-600 text-sm">Timely notifications enable communities to navigate safely and maintain livelihoods.</p>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                <h3 class="text-2xl font-bold text-center mb-8 font-heading section-title">User Journey</h3>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-green-50 p-6 rounded-xl text-center card-hover border border-green-100">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-primary mb-4 mx-auto shadow-sm">
                            <i class="fas fa-satellite-dish text-xl"></i>
                        </div>
                        <h4 class="font-semibold mb-2 font-heading">System Detects</h4>
                        <p class="text-gray-600 text-sm">Smart Lake technology identifies a large water hyacinth mat moving towards an area through remote satellite sensing technology.</p>
                    </div>
                    
                    <div class="bg-green-50 p-6 rounded-xl text-center card-hover border border-green-100">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-primary mb-4 mx-auto shadow-sm">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <h4 class="font-semibold mb-2 font-heading">Cooperative Receives Alerts</h4>
                        <p class="text-gray-600 text-sm">Lake Basin Cooperative gets automated alert with map visualizations showing the affected areas.</p>
                    </div>
                    
                    <div class="bg-green-50 p-6 rounded-xl text-center card-hover border border-green-100">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-primary mb-4 mx-auto shadow-sm">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <h4 class="font-semibold mb-2 font-heading">Alerts & Reports</h4>
                        <p class="text-gray-600 text-sm">The cooperative sends an alert and updates on the movement on the areas that need to be controlled. They can also generate reports based on this data.</p>
                    </div>
                    
                    <div class="bg-green-50 p-6 rounded-xl text-center card-hover border border-green-100">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-primary mb-4 mx-auto shadow-sm">
                            <i class="fas fa-map-marked-alt text-xl"></i>
                        </div>
                        <h4 class="font-semibold mb-2 font-heading">Adept Planning</h4>
                        <p class="text-gray-600 text-sm">With the data, they use it to counter the water hyacinth as it moves through the lake based off the lake currents and winds.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">Technical Implementation</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">How our system works to protect Lake Victoria</p>
            </div>
            
            <div class="flex flex-col lg:flex-row items-center gap-10 mb-16">
                <div class="lg:w-1/2 order-2 lg:order-1">
                    <p class="text-gray-700 mb-6 text-lg">Remote sensing technology captures high resolution imagery of L.Victoria, AI algorithms analyze images to detect hyacinth presence and movement patterns. Movement reports are automatically compiled and categorized by severity and integrated system sends alerts.</p>
                    
                    <p class="text-gray-700 mb-6 text-lg">Finally, local cooperatives and government agencies are notified on the movement of the hyacinth patterns. They are then able to plan operations based off of this data.</p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-8">
                        <div class="bg-green-50 p-4 rounded-lg text-center card-hover border border-green-100">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-2 shadow-sm">
                                <i class="fas fa-camera"></i>
                            </div>
                            <p class="text-sm font-medium">Data Capture</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center card-hover border border-green-100">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-2 shadow-sm">
                                <i class="fas fa-broadcast-tower"></i>
                            </div>
                            <p class="text-sm font-medium">Data Transmission</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center card-hover border border-green-100">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-primary mx-auto mb-2 shadow-sm">
                                <i class="fas fa-bell"></i>
                            </div>
                            <p class="text-sm font-medium">Timely Alerts</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 order-1 lg:order-2">
                    <img src="https://i.pinimg.com/1200x/85/69/d2/8569d2290dd736d17188b10299526438.jpg" 
                         alt="Technical Implementation" class="rounded-xl shadow-lg w-full h-72 object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Use Cases Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">Use Cases</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Who benefits from our solution</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                <p class="text-gray-700 text-lg text-center max-w-3xl mx-auto">Our solution can be used by local cooperatives near the lake ecosystem, NGO's and government agencies to track the movement of the water hyacinth mat through monitoring the currents and wind, which help in distribution and dispersal. The system provides useful data, forecasts its movement that helps the involved players to track and manage the water weed distribution and dispersal.</p>
                
                <div class="grid md:grid-cols-3 gap-6 mt-10">
                    <div class="bg-primaryLight p-6 rounded-xl text-center">
                        <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2 font-heading">Local Cooperatives</h3>
                        <p class="text-gray-600 text-sm">Receive timely alerts to navigate safely and maintain fishing activities</p>
                    </div>
                    
                    <div class="bg-primaryLight p-6 rounded-xl text-center">
                        <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                            <i class="fas fa-hands-helping text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2 font-heading">NGOs</h3>
                        <p class="text-gray-600 text-sm">Access data to plan and implement effective conservation efforts</p>
                    </div>
                    
                    <div class="bg-primaryLight p-6 rounded-xl text-center">
                        <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-primary mx-auto mb-4 shadow-sm">
                            <i class="fas fa-landmark text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2 font-heading">Government Agencies</h3>
                        <p class="text-gray-600 text-sm">Utilize insights for policy making and resource allocation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">Environmental Impact</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Positive changes our solution brings to Lake Victoria</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-primary card-hover shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-primary mb-6 shadow-sm">
                        <i class="fas fa-faucet text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Improved Water Quality</h3>
                    <p class="text-gray-600">Contributes to better water flow, increased oxygen levels and reduced stagnation in affected areas.</p>
                </div>
                
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-primary card-hover shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-primary mb-6 shadow-sm">
                        <i class="fas fa-fish text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Biodiversity Protection</h3>
                    <p class="text-gray-600">Tracking hyacinth coverage and limiting its growth helps to preserve habitat for native fish species and other aquatic organisms in the lake.</p>
                </div>
                
                <div class="bg-green-50 p-8 rounded-xl border-l-4 border-primary card-hover shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-primary mb-6 shadow-sm">
                        <i class="fas fa-seedling text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Sustainable Practices</h3>
                    <p class="text-gray-600">The system encourages community based environmental monitoring and collective action for lake conservation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Future Opportunities Section -->
    <section id="future" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 font-heading section-title">Future Opportunities</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Our vision for expanding the solution</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mx-auto mb-6 shadow-sm">
                        <i class="fas fa-mobile-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Mobile Integration</h3>
                    <p class="text-gray-600">Integration with mobile platforms for direct SMS alerts to NGO's, government agencies and local cooperatives.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mx-auto mb-6 shadow-sm">
                        <i class="fas fa-expand-arrows-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Regional Expansion</h3>
                    <p class="text-gray-600">Coverage expansion to multiple lake regions across Kenya Uganda and Tanzania.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl text-center card-hover shadow-sm border border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mx-auto mb-6 shadow-sm">
                        <i class="fas fa-handshake text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 font-heading">Strategic Partnerships</h3>
                    <p class="text-gray-600">Strategic partnerships with local cooperatives for scaling and sustainability for transformation of the environment.</p>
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
                    <p class="text-xl mt-2">Hectares Monitored</p>
                </div>
                <div>
                    <div class="stat-number">24/7</div>
                    <p class="text-xl mt-2">Real-time Monitoring</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-heading">Join Us in Protecting Lake Victoria</h2>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">Partner with SmartLake Venture to combat water hyacinth invasion and support sustainable lake ecosystems.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#contact" class="px-8 py-4 btn-primary text-white rounded-lg font-semibold hover:shadow-md transition-all flex items-center justify-center">
                    Get In Touch <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <a href="https://smartlake.teclesup.co.ke" class="px-8 py-4 border-2 border-primary text-primary rounded-lg font-semibold hover:bg-green-50 transition-colors flex items-center justify-center">
                    Visit Our Platform <i class="fas fa-external-link-alt ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-dark text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white mr-2">
                            <i class="fas fa-water text-xl"></i>
                        </div>
                        <span class="text-xl font-bold font-heading">SMARTLAKE VENTURE</span>
                    </div>
                    <p class="text-gray-400 mb-6">Using technology to protect Lake Victoria from water hyacinth invasion.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6 font-heading">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#challenge" class="text-gray-400 hover:text-white transition-colors">The Challenge</a></li>
                        <li><a href="#solution" class="text-gray-400 hover:text-white transition-colors">Our Solution</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-white transition-colors">How It Works</a></li>
                        <li><a href="#impact" class="text-gray-400 hover:text-white transition-colors">Impact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6 font-heading">Resources</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Research Papers</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Case Studies</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">API Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-6 font-heading">Contact Us</h3>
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
                <p>&copy; 2023 SmartLake Venture. All rights reserved. <a href="https://smartlake.teclesup.co.ke" class="underline hover:text-white transition-colors">smartlake.teclesup.co.ke</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu functionality
        const menuToggle = document.getElementById('menu-toggle');
        const menuClose = document.getElementById('menu-close');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.add('open');
            document.body.style.overflow = 'hidden';
        });
        
        menuClose.addEventListener('click', () => {
            mobileMenu.classList.remove('open');
            document.body.style.overflow = 'auto';
        });
        
        // Close menu when clicking on links
        const mobileLinks = document.querySelectorAll('#mobile-menu a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('open');
                document.body.style.overflow = 'auto';
            });
        });
        
        // Navigation highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('nav a');
            
            window.addEventListener('scroll', function() {
                let current = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (pageYOffset >= (sectionTop - 200)) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('text-primary', 'font-medium');
                    if (link.getAttribute('href').substring(1) === current) {
                        link.classList.add('text-primary', 'font-medium');
                    }
                });
            });
        });
    </script>
</body>
</html>