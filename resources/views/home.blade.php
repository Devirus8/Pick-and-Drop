<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobeSend - Package Delivery Through Travelers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('pickdrop/css/style.css') }}">
    <script src="{{ asset('pickdrop/js/script.js') }}" defer></script>
</head>
<body>

    <header>
        <div class="container header-container">
            <a href="#" class="logo">P<span class="box"></span>CK & DR <span class="universe"></span>P</a>
            <nav id="main-nav">
                <ul>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                    <li><a href="#" class="btn" id="open-signup-modal-header">Sign Up</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-btn" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>


    <div id="main-content">
        <section class="hero">
            <div class="container">
                <h1>Send Packages Abroad With Trusted Travelers</h1>
                <p>Connect with travelers heading to your destination and save up to 70% compared to traditional shipping services. Fast, reliable, and cost-effective international package delivery.</p>
                <div class="hero-buttons">
                    <a href="#" class="btn btn-primary">I Need to Send a Package</a>
                    <a href="#" class="btn">I'm a Traveler</a>
                </div>
            </div>
        </section>

        
        <section class="how-it-works" id="how-it-works">
            <div class="container">
                <h2 class="section-title">How PickN-Drop Works</h2>
                <div class="steps">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Find a Traveler</h3>
                        <p>Browse our platform for travelers going to your desired destination. 
                              Check their profiles, ratings, and trip details.</p>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>Connect & Agree</h3>
                        <p>Message the traveler to discuss package details, delivery terms, and compensation. 
                              Our secure messaging keeps you protected.</p>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                        <h3>Track Delivery</h3>
                        <p>Once agreed, arrange the handoff. Track the journey and receive notifications when
                              your package is delivered.</p>
                    </div>
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <h3>Trust Every Trip</h3>
                        <p>Pay Safely,Deliver confidently!. At Pick and Drop logistics,your money is held securely
                            Senders pay on submission, travellers get paid only upon delivery
                            .</p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="about-us" id="about">
            <div class="container">
                <h2 class="section-title">About PickN-Drop</h2>
                <div class="about-content">
                    <div class="about-text">
                        <h2>Connecting People Across Borders</h2>
                        <p>PickNDrop  was founded in 2011 with a simple idea: leverage the power of global travel to make international shipping more affordable and personal. 
                             There by linking real time travelers with citizens who are willing to send packages to their siblings abroad through fast and secure means
                        </p>
                        <p>We've created a trusted community where senders can connect with verified travelers heading to their desired destinations. Our platform facilitates secure transactions and provides peace of mind through our verification system and user reviews.</p>
                        <p>Whether you're sending important documents, gifts to loved ones, or business samples, PickNDrop offers a faster, cheaper alternative to traditional shipping services.</p>
                        <a href="#" class="btn btn-primary">Learn More About Us</a>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="People at airport">
                    </div>
                </div>
            </div>
        </section>

        
        <section class="testimonials" id="testimonials">
            <div class="container">
                <h2 class="section-title">What Our Users Say</h2>
                <div class="testimonial-grid">
                    <div class="testimonial">
                        <div class="testimonial-header">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah J." class="testimonial-img">
                            <div>
                                <div class="testimonial-name">Sarah J.</div>
                                <div class="testimonial-role">Sender from UK</div>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p>"I needed to send important documents to my sister in Australia urgently. 
                              Through PickNDrop, I found a student traveling there the next day.
                              The documents arrived safely in just 2 days for a fraction of what FedEx quoted!"</p>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-header">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Michael T." class="testimonial-img">
                            <div>
                                <div class="testimonial-name">Michael T.</div>
                                <div class="testimonial-role">Traveler from USA</div>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p>"As a frequent business traveler to Asia, PickNDrop has helped me offset my travel
                              costs significantly. The platform is easy to use, and I've met some wonderful people
                               through delivering their packages."</p>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-header">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Amina K." class="testimonial-img">
                            <div>
                                <div class="testimonial-name">Amina K.</div>
                                <div class="testimonial-role">Sender from Kenya</div>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p>"I was skeptical at first, but PickNDrop verification system gave me confidence. 
                              I've now sent 3 packages to family in London with different travelers,
                              saving over $300 compared to DHL. Highly recommend!"</p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="cta">
            <div class="container">
                <h2>Ready to Send or Travel?</h2>
                <p>Join our growing community of senders and travelers making international shipping more affordable and personal.</p>
                <a href="#" class="btn" id="open-signup-modal">Create Free Account</a>
            </div>
        </section>
    </div>

    
    <div class="dashboard" id="dashboard">
        <div class="dashboard-header">
            <div class="container">
                <h1 class="text-3xl font-bold text-white">My Dashboard</h1>
            </div>
        </div>
                
        <div class="container dashboard-container">
            <div class="dashboard-sidebar">
                <div class="user-profile">
                    <div class="user-avatar" id="user-avatar">
                        
                    </div>
                    <div class="user-info">
                        <h3 id="dashboard-username">User Name</h3>
                        <p id="dashboard-email">user@example.com</p>
                    </div>
                </div>
                                
                <ul class="nav-menu">
                    <li><a href="#" class="active" data-section="overview"><i class="fas fa-tachometer-alt"></i> Overview</a></li>
                    <li><a href="#" data-section="packages"><i class="fas fa-box-open"></i> My Packages</a></li>
                    <li><a href="#" data-section="travels"><i class="fas fa-plane"></i> My Travels</a></li>
                    <li><a href="#" data-section="messages"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="#" data-section="profile"><i class="fas fa-user"></i> Profile Settings</a></li>
                    <li><a href="#" id="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
                        
            <div class="dashboard-main">
                
                <div class="dashboard-section active" id="overview-section">
                    <h2 class="text-2xl font-bold mb-6">Welcome Back, <span id="welcome-name">User</span>!</h2>
                                        
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3 id="active-packages">5</h3>
                            <p>Active Packages</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="completed-deliveries">6</h3>
                            <p>Completed Deliveries</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="savings">$100</h3>
                            <p>Total Savings</p>
                        </div>
                        <div class="stat-card">
                            <h3 id="travelers">4</h3>
                            <p>Trusted Travelers</p>
                        </div>
                    </div>
                                        
                    <div class="package-list">
                        <h3 class="text-xl font-semibold mb-4">Recent Packages</h3>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Documents to London</h4>
                                <p>Traveler: John D. • Delivery by: Jun 15, 2023</p>
                            </div>
                            <div class="package-status status-in-transit">In Transit</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Gift to New York</h4>
                                <p>Traveler: Sarah M. • Delivery by: May 28, 2023</p>
                            </div>
                            <div class="package-status status-delivered">Delivered</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Business Samples to Tokyo</h4>
                                <p>Traveler: Michael T. • Delivery by: Jun 5, 2023</p>
                            </div>
                            <div class="package-status status-pending">Pending</div>
                        </div>
                    </div>
                </div>
                                
                
                <div class="dashboard-section" id="packages-section">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">My Packages</h2>
                        <button class="btn btn-primary" id="new-package-btn">
                            <i class="fas fa-plus mr-2"></i> New Package
                        </button>
                    </div>
                                        
                    <div class="package-list">
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Documents to London</h4>
                                <p>Traveler: John D. • Delivery by: Jun 15, 2025</p>
                            </div>
                            <div class="package-status status-in-transit">In Transit</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Gift to New York</h4>
                                <p>Traveler: Sarah M. • Delivery by: May 28, 2025</p>
                            </div>
                            <div class="package-status status-delivered">Delivered</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Business Samples to Turkedy</h4>
                                <p>Traveler: Michael T. • Delivery by: Aug 5, 2023</p>
                            </div>
                            <div class="package-status status-pending">Pending</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Medical Supplies to France</h4>
                                <p>Traveler: Emma C. • Delivery by: Sep 10, 2025</p>
                            </div>
                            <div class="package-status status-delivered">Delivered</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Electronics to Canada</h4>
                                <p>Traveler: De VIrus. • Delivery by: Sep 05, 2025</p>
                            </div>
                            <div class="package-status status-cancelled">Cancelled</div>
                        </div>
                    </div>
                </div>
                                
                
                <div class="dashboard-section" id="travels-section">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">My Travel Plans</h2>
                        <button class="btn btn-primary" id="new-travel-btn">
                            <i class="fas fa-plus mr-2"></i> Add Travel
                        </button>
                    </div>
                                        
                    <div class="package-list">
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Douala, Cameroon</h4>
                                <p>Aug 20, 2025 - Sep 04, 2025 • 2 packages available</p>
                            </div>
                            <div class="package-status status-in-transit">Active</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Yaounde, Cameroon</h4>
                                <p>Aug 21, 2025 - Aug 25, 2025 • 3 packages delivered</p>
                            </div>
                            <div class="package-status status-delivered">Completed</div>
                        </div>
                                                
                        <div class="package-item">
                            <div class="package-info">
                                <h4>Tokyo, Japan</h4>
                                <p>Aug 5, 2024 - Nov 15, 2025 • 1 package delivered</p>
                            </div>
                            <div class="package-status status-delivered">Completed</div>
                        </div>
                    </div>
                </div>
                                
                
                <div class="dashboard-section" id="messages-section">
                    <h2 class="text-2xl font-bold mb-6">Messages</h2>
                    <div class="bg-gray-100 p-6 rounded-lg text-center">
                        <i class="fas fa-envelope-open-text text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">You have no new messages</p>
                    </div>
                </div>
                                
                
                <div class="dashboard-section" id="profile-section">
                    <h2 class="text-2xl font-bold mb-6">Profile Settings</h2>
                                        
                    <form id="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="profile-first-name">First Name</label>
                                <input type="text" id="profile-first-name" required>
                            </div>
                            <div class="form-group">
                                <label for="profile-last-name">Last Name</label>
                                <input type="text" id="profile-last-name" required>
                            </div>
                        </div>
                                                
                        <div class="form-group">
                            <label for="profile-email">Email</label>
                            <input type="email" id="profile-email" required>
                        </div>
                                                
                        <div class="form-group">
                            <label for="profile-phone">Phone Number</label>
                            <input type="tel" id="profile-phone">
                        </div>
                                                
                        <div class="form-group">
                            <label for="profile-address">Address</label>
                            <textarea id="profile-address" rows="3"></textarea>
                        </div>
                                                
                        <div class="form-group">
                            <label for="profile-country">Country</label>
                            <select id="profile-country" required>
                                <option value="">Select Country</option>
                                <option value="US">United States</option>
                                <option value="UK">United Kingdom</option>
                                <option value="CA">Canada</option>
                                <option value="AU">Australia</option>
                                <option value="NG">Nigeria</option>
                                
                            </select>
                        </div>
                                                
                        <div class="form-group">
                            <label>Profile Photo</label>
                            <div class="flex items-center mt-2">
                                <div class="user-avatar mr-4" id="profile-avatar-preview">
                                    
                                </div>
                                <input type="file" id="profile-photo" accept="image/*" class="hidden">
                                <button type="button" id="upload-photo-btn" class="btn">Change Photo</button>
                            </div>
                        </div>
                                                
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
                
                   <div class="dashboard-section" id="view-trip-section">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Trip Details</h2>
                        <button class="btn" onclick="history.back()">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Travels
                        </button>
                    </div>
                    
                    <div class="trip-details">
                        <div class="trip-info">
                            <h3 class="text-xl font-semibold mb-4">Trip Information</h3>
                            
                            <div class="trip-detail-item">
                                <div class="trip-detail-label">Destination:</div>
                                <div class="trip-detail-value">Douala, Cameroon</div>
                            </div>
                            
                            <div class="trip-detail-item">
                                <div class="trip-detail-label">Travel Dates:</div>
                                <div class="trip-detail-value">Aug 20, 2025 - Sep 04, 2025</div>
                            </div>
                            
                            <div class="trip-detail-item">
                                <div class="trip-detail-label">Available Space:</div>
                                <div class="trip-detail-value">2 packages (up to 10kg total)</div>
                            </div>
                            
                            <div class="trip-detail-item">
                                <div class="trip-detail-label">Travel Type:</div>
                                <div class="trip-detail-value">Round Trip</div>
                            </div>
                            
                            <div class="trip-detail-item">
                                <div class="trip-detail-label">Status:</div>
                                <div class="trip-detail-value">
                                    <span class="package-status status-in-transit">Active</span>
                                </div>
                            </div>
                            
                            <div class="trip-description">
                                <h3>Description</h3>
                                <p>I'll be traveling to Douala for business meetings and have space in my luggage for packages. I'm happy to help fellow travelers send items to this region. Will be staying at the Hilton Hotel near the airport for most of my stay.</p>
                            </div>
                        </div>
                        
                        <div class="trip-actions">
                            <div class="traveler-info">
                                <div class="traveler-avatar" id="traveler-avatar">JD</div>
                                <div class="traveler-details">
                                    <h4>John Davidson</h4>
                                    <p>Verified Traveler</p>
                                    <div class="rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span>(42 reviews)</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                <button class="action-button btn-book">
                                    <i class="fas fa-calendar-check"></i> Book This Trip
                                </button>
                                <button class="action-button btn-contact">
                                    <i class="fas fa-comment"></i> Contact Traveler
                                </button>
                                <button class="action-button btn-share">
                                    <i class="fas fa-share-alt"></i> Share Trip
                                </button>
                            </div>
                            
                            <div class="mt-6">
                                <h4 class="font-semibold mb-3">Trip Highlights</h4>
                                <ul class="space-y-2 text-sm">
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                        <span>Flexible pickup/drop-off times</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                        <span>Secure handling of packages</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                        <span>Real-time tracking updates</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                        <span>Insurance coverage included</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal" id="new-package-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Create New Package</h2>
            <form id="new-package-form">
                <div class="form-group">
                    <label for="package-name">Package Name</label>
                    <input type="text" id="package-name" placeholder="e.g. Documents, Gift, etc." required>
                </div>
                                
                <div class="form-row">
                    <div class="form-group">
                        <label for="package-from">From (City)</label>
                        <input type="text" id="package-from" required>
                    </div>
                    <div class="form-group">
                        <label for="package-to">To (City)</label>
                        <input type="text" id="package-to" required>
                    </div>
                </div>
                                
                <div class="form-group">
                    <label for="package-description">Description</label>
                    <textarea id="package-description" rows="3" placeholder="Describe what you're sending"></textarea>
                </div>
                                
                <div class="form-group">
                    <label for="package-size">Package Size</label>
                    <select id="package-size" required>
                        <option value="">Select Size</option>
                        <option value="small">Small (up to 1kg)</option>
                        <option value="medium">Medium (1-5kg)</option>
                        <option value="large">Large (5-10kg)</option>
                        <option value="xlarge">Extra Large (10-20kg)</option>
                    </select>
                </div>
                                
                <div class="form-group">
                    <label for="package-delivery-date">Desired Delivery Date</label>
                    <input type="date" id="package-delivery-date" required>
                </div>
                                
                <div class="form-group">
                    <label for="package-recipient">Recipient Details</label>
                    <textarea id="package-recipient" rows="2" placeholder="Recipient name, address, and contact info" required></textarea>
                </div>
                                
                <button type="submit" class="btn btn-primary">Create Package</button>
            </form>
        </div>
    </div>

    
    <div class="modal" id="new-travel-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Add Travel Plan</h2>
            <form id="new-travel-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="travel-from">From (City)</label>
                        <input type="text" id="travel-from" required>
                    </div>
                    <div class="form-group">
                        <label for="travel-to">To (City)</label>
                        <input type="text" id="travel-to" required>
                    </div>
                </div>
                                
                <div class="form-row">
                    <div class="form-group">
                        <label for="travel-departure">Departure Date</label>
                        <input type="date" id="travel-departure" required>
                    </div>
                    <div class="form-group">
                        <label for="travel-return">Return Date</label>
                        <input type="date" id="travel-return">
                    </div>
                </div>
                                
                <div class="form-group">
                    <label for="travel-capacity">Available Free Spacing</label>
                    <select id="travel-capacity" required>
                        <option value="1">1kg</option>
                        <option value="2">1-5kg</option>
                        <option value="3">5-10kg</option>
                        <option value="4">10-20kg</option>
                        <option value="5">20kg+</option>
                    </select>
                </div>
                                
                <div class="form-group">
                    <label for="travel-notes">Additional Notes</label>
                    <textarea id="travel-notes" rows="3" placeholder="Any special instructions or preferences"></textarea>
                </div>
                                
                <button type="submit" class="btn btn-primary">Add Travel Plan</button>
            </form>
        </div>
    </div>

    
    <div class="modal" id="login-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Login to Your Account</h2>
            <form id="login-form" action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="login-email">Email</label>
                    <input type="email" id="login-email" name="email" required>
                    <div class="error-message" id="login-email-error"></div>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" required minlength="8">
                    <div class="error-message" id="login-password-error"></div>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <p class="toggle-form">Don't have an account? <a href="#" id="show-signup">Sign up</a></p>
            </form>
        </div>
    </div>

    
    <div class="modal" id="signup-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <form id="signup-form" action="{{ route('register') }}" method="POST">
                @csrf
                 <h2>Create Your Account</h2>
                <div class="form-group">
                    <label for="signup-name">Full Name</label>
                    <input type="text" id="signup-name" name="name" required>
                    <div class="error-message" id="signup-name-error"></div>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="signup-email">Email</label>
                    <input type="email" id="signup-email" name="email" required>
                    <div class="error-message" id="signup-email-error"></div>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="role">Select Role</label>
                    <select id="role" name="role" required>
                        <option value="" disabled selected>Select your role</option>
                        <option value="traveller">Traveller</option>
                        <option value="sender">Sender</option>
                    </select>
                    <div class="error-message" id="signup-role-error"></div>
                    @error('role')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="signup-password">Password (min 8 characters)</label>
                    <input type="password" id="signup-password" name="password" required minlength="8">
                    <div class="error-message" id="signup-password-error"></div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="signup-confirm">Confirm Password</label>
                    <input type="password" id="signup-confirm" name="password_confirmation" required>
                    <div class="error-message" id="signup-confirm-error"></div>
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="terms" required> I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                    </label>
                    <div class="error-message" id="terms-error"></div>
                </div>
                <button type="submit" class="btn btn-primary">Create Account</button>
                <p class="toggle-form">Already have an account? <a href="#" id="show-login">Login</a></p>
            </form>
        </div>
    </div>

    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>GlobeSend</h3>
                    <p>Making international shipping affordable through trusted traveler networks.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#testimonials">Reviews</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Safety Guidelines</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Shipping St, Global City</li>
                        <li><i class="fas fa-phone"></i> +1 (316) 257-2055</li>
                        <li><i class="fas fa-envelope"></i> info@drop.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2011 Pick&Drop. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="script.js"></script>
</body>
</html>