  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlobeSend - Package Delivery Through Travelers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('pickdrop/js/script.js') }}" ></script>
    <link rel="stylesheet" href="{{ asset('pickdrop/css/style.css') }}">
    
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
                   
                </ul>
            </nav>
            <div class="mobile-menu-btn" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>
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
                        <h3 id="dashboard-username">{{ Auth::user()->name }}</h3>
                        <p id="dashboard-email">{{ Auth::user()->email }}</p>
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
                    <h2 class="text-2xl font-bold mb-6">Welcome Back, <span id="welcome-name">{{ Auth::user()->name }}</span>!</h2>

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
                                
                <div class="form-group"><
                    <label for="travel-notes">Additional Notes</label>
                    <textarea id="travel-notes" rows="3" placeholder="Any special instructions or preferences"></textarea>
                </div>
                                
                <button type="submit" class="btn btn-primary">Add Travel Plan</button>
            </form>
        </div>
    </div>
  
</body>
</html>