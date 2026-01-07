// =========================
// GLOBAL VARIABLES & CONFIG
// =========================
let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;
let products = [];
let filteredProducts = [];
let siteConfig = {};

// =========================
// DATA LOADING FUNCTIONS
// =========================
async function loadData() {
    try {
        // Load JSON data
        const response = await fetch('data.json');
        const data = await response.json();
        
        // Store data in variables
        siteConfig = data.siteConfig;
        products = data.products || [];
        filteredProducts = [...products];
        
        // Store in localStorage for offline use
        localStorage.setItem('siteConfig', JSON.stringify(siteConfig));
        localStorage.setItem('products', JSON.stringify(products));
        
        return data;
    } catch (error) {
        console.error('Error loading data:', error);
        return loadFromLocalStorage();
    }
}

function loadFromLocalStorage() {
    const storedConfig = localStorage.getItem('siteConfig');
    const storedProducts = localStorage.getItem('products');
    
    if (storedConfig) siteConfig = JSON.parse(storedConfig);
    if (storedProducts) products = JSON.parse(storedProducts);
    filteredProducts = [...products];
    
    return { siteConfig, products };
}

// =========================
// INITIALIZATION
// =========================
async function initApp() {
    // Load data
    await loadData();
    
    // Update page title and meta
    updatePageMeta();
    
    // Initialize based on current page
    const path = window.location.pathname;
    const page = path.split('/').pop().split('.')[0] || 'home';
    
    switch (page) {
        case 'home':
            initHomePage();
            break;
        case 'products':
            initProductsPage();
            break;
        case 'login':
            initLoginPage();
            break;
        case 'register':
            initRegisterPage();
            break;
        case 'dashboard':
            initDashboardPage();
            break;
        case 'cart':
            initCartPage();
            break;
        case 'payment':
            initPaymentPage();
            break;
        case 'profile':
            initProfilePage();
            break;
        case 'about':
            initAboutPage();
            break;
        case 'contact':
            initContactPage();
            break;
        case 'faq':
            initFAQPage();
            break;
        default:
            initHomePage();
    }
}

// =========================
// PAGE META FUNCTIONS
// =========================
function updatePageMeta() {
    // Update page title
    const pageName = getPageName();
    document.title = `${pageName} - ${siteConfig.name || 'Stationary World'}`;
    
    // Update logo and site name
    const logoElements = document.querySelectorAll('.logo');
    logoElements.forEach(logo => {
        if (logo.querySelector('i')) {
            logo.querySelector('i').className = siteConfig.logo || 'fas fa-pencil-alt';
        }
        if (logo.querySelector('span')) {
            logo.querySelector('span').textContent = siteConfig.name || 'Stationary World';
        }
    });
    
    // Update footer
    const footerLogo = document.querySelector('.footer-logo');
    if (footerLogo) {
        const icon = footerLogo.querySelector('i');
        const text = footerLogo.querySelector('span');
        if (icon) icon.className = siteConfig.logo || 'fas fa-pencil-alt';
        if (text) text.textContent = siteConfig.name || 'Stationary World';
    }
    
    // Update tagline
    const taglineElements = document.querySelectorAll('.hero-subtitle, .tagline');
    taglineElements.forEach(element => {
        if (element.classList.contains('tagline') || element.classList.contains('hero-subtitle')) {
            element.textContent = siteConfig.tagline || 'Your one-stop destination for premium stationary items';
        }
    });
}

function getPageName() {
    const path = window.location.pathname;
    const page = path.split('/').pop().split('.')[0] || 'home';
    
    const pageNames = {
        'home': 'Home',
        'products': 'Products',
        'login': 'Login',
        'register': 'Register',
        'dashboard': 'Dashboard',
        'cart': 'My Cart',
        'payment': 'Payment',
        'profile': 'My Profile',
        'about': 'About Us',
        'contact': 'Contact Us',
        'faq': 'FAQ'
    };
    
    return pageNames[page] || 'Stationary World';
}

// =========================
// AUTHENTICATION FUNCTIONS
// =========================
function updateAuthUI() {
    const authButtons = document.getElementById('authButtons');
    const userProfile = document.getElementById('userProfile');
    const userName = document.getElementById('userName');
    
    if (currentUser) {
        if (authButtons) authButtons.style.display = 'none';
        if (userProfile) {
            userProfile.style.display = 'flex';
            userProfile.addEventListener('click', openSidebar);
        }
        if (userName) userName.textContent = currentUser.name.split(' ')[0];
        
        // Update sidebar user info
        const sidebarUserName = document.getElementById('sidebarUserName');
        const sidebarUserEmail = document.getElementById('sidebarUserEmail');
        if (sidebarUserName) sidebarUserName.textContent = currentUser.name;
        if (sidebarUserEmail) sidebarUserEmail.textContent = currentUser.email;
    } else {
        if (authButtons) authButtons.style.display = 'flex';
        if (userProfile) userProfile.style.display = 'none';
    }
}

function loginUser(email, password) {
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const user = users.find(u => u.email === email && u.password === password);
    
    if (user) {
        currentUser = user;
        localStorage.setItem('currentUser', JSON.stringify(user));
        return { success: true, user };
    }
    return { success: false, message: 'Invalid email or password' };
}

function registerUser(name, email, phone, password, confirmPassword) {
    // Validation
    if (!name || !email || !password) {
        return { success: false, message: 'All fields are required' };
    }
    
    if (password !== confirmPassword) {
        return { success: false, message: 'Passwords do not match!' };
    }
    
    if (password.length < 6) {
        return { success: false, message: 'Password must be at least 6 characters' };
    }
    
    const users = JSON.parse(localStorage.getItem('users')) || [];
    if (users.find(u => u.email === email)) {
        return { success: false, message: 'Email already exists!' };
    }
    
    const newUser = {
        id: Date.now(),
        name,
        email,
        phone,
        password,
        address: '',
        city: '',
        state: '',
        zip: '',
        joinDate: new Date().toISOString().split('T')[0]
    };
    
    users.push(newUser);
    localStorage.setItem('users', JSON.stringify(users));
    currentUser = newUser;
    localStorage.setItem('currentUser', JSON.stringify(newUser));
    
    return { success: true, user: newUser };
}

function logoutUser() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('currentUser');
        currentUser = null;
        window.location.href = 'home.html';
    }
}

// =========================
// CART FUNCTIONS
// =========================
function getUserCart() {
    const carts = JSON.parse(localStorage.getItem('userCart')) || [];
    return carts.find(c => c.userId === currentUser?.id) || { userId: currentUser?.id, items: [] };
}

function saveCart(cart) {
    const carts = JSON.parse(localStorage.getItem('userCart')) || [];
    const index = carts.findIndex(c => c.userId === currentUser.id);
    
    if (index !== -1) {
        carts[index] = cart;
    } else {
        carts.push(cart);
    }
    
    localStorage.setItem('userCart', JSON.stringify(carts));
}

function addToCart(productId, quantity = 1) {
    if (!currentUser) {
        showNotification('Please login to add items to cart', 'error');
        setTimeout(() => window.location.href = 'login.html', 1500);
        return;
    }
    
    const product = products.find(p => p.id === productId);
    if (!product) {
        showNotification('Product not found', 'error');
        return;
    }
    
    let cart = getUserCart();
    const existingItem = cart.items.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += parseInt(quantity);
    } else {
        cart.items.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: parseInt(quantity)
        });
    }
    
    saveCart(cart);
    updateCartCount();
    showNotification(`${quantity}x ${product.name} added to cart!`);
}

function removeFromCart(productId) {
    const cart = getUserCart();
    cart.items = cart.items.filter(item => item.id !== productId);
    saveCart(cart);
    updateCartCount();
    showNotification('Item removed from cart');
}

function updateCartQuantity(productId, change) {
    const cart = getUserCart();
    const item = cart.items.find(item => item.id === productId);
    
    if (item) {
        item.quantity += change;
        
        if (item.quantity < 1) {
            removeFromCart(productId);
        } else {
            saveCart(cart);
            updateCartCount();
            showNotification('Cart updated');
        }
    }
}

function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        const cart = getUserCart();
        cart.items = [];
        saveCart(cart);
        updateCartCount();
        showNotification('Cart cleared');
        return true;
    }
    return false;
}

function updateCartCount() {
    if (!currentUser) {
        document.querySelectorAll('.cart-count, #cartCount').forEach(el => {
            el.textContent = '0';
        });
        return;
    }
    
    const cart = getUserCart();
    const count = cart.items.reduce((sum, item) => sum + item.quantity, 0);
    
    document.querySelectorAll('.cart-count, #cartCount, .cart-badge').forEach(el => {
        el.textContent = count;
    });
}

// =========================
// PRODUCT FUNCTIONS
// =========================
function displayProducts(productsToDisplay, containerId = 'productsGrid') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    if (productsToDisplay.length === 0) {
        container.innerHTML = `
            <div class="empty-state animate-fadeIn">
                <i class="fas fa-search fa-3x text-light mb-3"></i>
                <h3>No products found</h3>
                <p>Try adjusting your search or filter criteria.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = productsToDisplay.map(product => `
        <div class="product-card animate-fadeIn" data-id="${product.id}">
            ${product.originalPrice > product.price ? 
                `<div class="product-badge bg-error text-white">Sale</div>` : ''}
            <img src="${product.image}" alt="${product.name}" class="product-image">
            <div class="product-content">
                <h3 class="product-title">${product.name}</h3>
                <p class="text-light mb-2">${product.description}</p>
                
                <div class="flex items-center justify-between mb-3">
                    <div class="product-price text-primary">$${product.price.toFixed(2)}</div>
                    ${product.originalPrice > product.price ? 
                        `<div class="text-light line-through">$${product.originalPrice.toFixed(2)}</div>` : ''}
                </div>
                
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-1">
                        <i class="fas fa-star text-warning"></i>
                        <span>${product.rating}</span>
                        <span class="text-light">(${product.reviews})</span>
                    </div>
                    <div class="text-${product.stock > 10 ? 'success' : 'warning'}">
                        ${product.stock > 10 ? 'In Stock' : 'Low Stock'}
                    </div>
                </div>
                
                <div class="flex gap-2">
                    <button class="btn btn-primary flex-1" onclick="addToCart(${product.id})">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button class="btn btn-secondary flex-1" onclick="showProductDetails(${product.id})">
                        <i class="fas fa-eye"></i> View
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function filterProductsByCategory(category) {
    if (category === 'all') {
        filteredProducts = [...products];
    } else {
        filteredProducts = products.filter(product => product.category === category);
    }
    displayProducts(filteredProducts);
}

function searchProducts(searchTerm) {
    if (!searchTerm) {
        displayProducts(filteredProducts);
        return;
    }
    
    const term = searchTerm.toLowerCase();
    const filtered = products.filter(product => 
        product.name.toLowerCase().includes(term) ||
        product.description.toLowerCase().includes(term) ||
        product.category.toLowerCase().includes(term)
    );
    
    displayProducts(filtered);
}

function showProductDetails(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const modal = document.getElementById('productModal');
    if (!modal) return;
    
    const content = `
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
            <div class="grid md:grid-cols-2 gap-6 p-6">
                <div>
                    <img src="${product.image}" alt="${product.name}" class="w-full rounded-lg shadow-lg">
                </div>
                <div>
                    <h2 class="text-2xl font-bold mb-2">${product.name}</h2>
                    <p class="text-light mb-4">${product.description}</p>
                    
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl font-bold text-primary">$${product.price.toFixed(2)}</span>
                        ${product.originalPrice > product.price ? 
                            `<span class="text-light line-through">$${product.originalPrice.toFixed(2)}</span>` : ''}
                    </div>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center gap-1">
                            <i class="fas fa-star text-warning"></i>
                            <span class="font-bold">${product.rating}</span>
                            <span class="text-light">(${product.reviews} reviews)</span>
                        </div>
                        <div class="text-${product.stock > 10 ? 'success' : 'warning'}">
                            <i class="fas ${product.stock > 10 ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i>
                            ${product.stock} in stock
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="font-bold mb-2">Description</h3>
                        <p class="text-light">${product.longDescription}</p>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="font-bold mb-2">Features</h3>
                        <div class="flex flex-wrap gap-2">
                            ${product.features.map(feature => `
                                <span class="bg-light text-dark px-3 py-1 rounded-full text-sm">
                                    ${feature}
                                </span>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="font-bold mb-2">Specifications</h3>
                        <div class="space-y-2">
                            ${Object.entries(product.specs || {}).map(([key, value]) => `
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-light">${key}</span>
                                    <span class="font-medium">${value}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <label class="font-bold">Quantity:</label>
                        <div class="flex items-center gap-2">
                            <button class="btn btn-secondary px-3" onclick="updateQuantity(-1)">-</button>
                            <input type="number" id="detailQuantity" value="1" min="1" max="${product.stock}" 
                                   class="w-16 text-center border rounded">
                            <button class="btn btn-secondary px-3" onclick="updateQuantity(1)">+</button>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <button class="btn btn-primary flex-1" onclick="addToCartFromModal(${product.id})">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button class="btn btn-secondary flex-1" onclick="buyNow(${product.id})">
                            <i class="fas fa-bolt"></i> Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modalContent').innerHTML = content;
    modal.classList.add('active');
}

function closeModal() {
    document.getElementById('productModal').classList.remove('active');
}

// =========================
// PAGE SPECIFIC INITIALIZATIONS
// =========================
function initHomePage() {
    updateAuthUI();
    updateCartCount();
    displayProducts(products.slice(0, 4));
    setupCommonEventListeners();
    
    // Load testimonials if exists
    loadTestimonials();
}

function initProductsPage() {
    updateAuthUI();
    updateCartCount();
    displayProducts(filteredProducts);
    setupProductsPageListeners();
    
    // Setup category filters
    setupCategoryFilters();
}

function initLoginPage() {
    const form = document.getElementById('loginForm');
    if (form) {
        form.addEventListener('submit', handleLogin);
    }
    setupCommonEventListeners();
}

function initRegisterPage() {
    const form = document.getElementById('registerForm');
    if (form) {
        form.addEventListener('submit', handleRegister);
        setupPasswordValidation();
    }
    setupCommonEventListeners();
}

function initDashboardPage() {
    if (!currentUser) {
        window.location.href = 'login.html';
        return;
    }
    
    updateAuthUI();
    updateCartCount();
    loadDashboardStats();
    loadRecentOrders();
    setupDashboardListeners();
}

function initCartPage() {
    if (!currentUser) {
        window.location.href = 'login.html';
        return;
    }
    
    updateAuthUI();
    updateCartCount();
    renderCart();
    setupCartListeners();
}

function initPaymentPage() {
    if (!currentUser) {
        window.location.href = 'login.html';
        return;
    }
    
    updateAuthUI();
    updateCartCount();
    loadCartSummary();
    setupPaymentListeners();
}

function initProfilePage() {
    if (!currentUser) {
        window.location.href = 'login.html';
        return;
    }
    
    updateAuthUI();
    updateCartCount();
    loadProfileData();
    setupProfileListeners();
}

function initAboutPage() {
    updateAuthUI();
    updateCartCount();
    loadAboutContent();
    setupCommonEventListeners();
}

function initContactPage() {
    updateAuthUI();
    updateCartCount();
    loadContactInfo();
    setupContactForm();
    setupCommonEventListeners();
}

function initFAQPage() {
    updateAuthUI();
    updateCartCount();
    loadFAQs();
    setupCommonEventListeners();
}

// =========================
// EVENT HANDLERS
// =========================
function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    const result = loginUser(email, password);
    
    if (result.success) {
        showNotification('Login successful!', 'success');
        setTimeout(() => {
            window.location.href = 'dashboard.html';
        }, 1500);
    } else {
        showNotification(result.message, 'error');
    }
}

function handleRegister(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    const result = registerUser(name, email, phone, password, confirmPassword);
    
    if (result.success) {
        showNotification('Registration successful!', 'success');
        setTimeout(() => {
            window.location.href = 'dashboard.html';
        }, 1500);
    } else {
        showNotification(result.message, 'error');
    }
}

// =========================
// UTILITY FUNCTIONS
// =========================
function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    if (!notification) return;
    
    notification.textContent = message;
    notification.className = 'notification';
    
    if (type === 'error') {
        notification.classList.add('error');
    }
    
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

function openSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebar) sidebar.classList.add('active');
    if (overlay) overlay.classList.add('active');
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebar) sidebar.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

// =========================
// EVENT LISTENER SETUP
// =========================
function setupCommonEventListeners() {
    // Mobile menu toggle
    const menuToggle = document.getElementById('mobileMenuToggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            const navMenu = document.querySelector('.nav-menu');
            if (navMenu) {
                navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
            }
        });
    }
    
    // Sidebar controls
    const closeBtn = document.getElementById('closeSidebar');
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    
    const overlay = document.getElementById('sidebarOverlay');
    if (overlay) overlay.addEventListener('click', closeSidebar);
    
    // Logout button
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) logoutBtn.addEventListener('click', logoutUser);
    
    // Modal close
    const modalClose = document.getElementById('modalClose');
    if (modalClose) modalClose.addEventListener('click', closeModal);
    
    // Close modal on overlay click
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            closeModal();
        }
    });
}

function setupProductsPageListeners() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchProducts(e.target.value);
        });
    }
    
    const searchBtn = document.querySelector('.search-button');
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            searchProducts(searchInput?.value);
        });
    }
    
    const filterToggle = document.getElementById('filterToggle');
    if (filterToggle) {
        filterToggle.addEventListener('click', () => {
            const filter = document.getElementById('categoriesFilter');
            if (filter) {
                filter.style.display = filter.style.display === 'none' ? 'block' : 'none';
            }
        });
    }
}

// =========================
// INITIALIZE APP
// =========================
document.addEventListener('DOMContentLoaded', initApp);
// =========================
// CONTACT PAGE FUNCTIONS
// =========================
function initContactPage() {
    updateAuthUI();
    updateCartCount();
    loadContactInfo();
    setupContactForm();
    setupCommonEventListeners();
    
    // Initialize animations
    initPageAnimations();
}

function loadContactInfo() {
    const contactDetails = document.getElementById('contactDetails');
    if (!contactDetails) return;
    
    contactDetails.innerHTML = `
        <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h4>Address</h4>
                <p>123 Stationary Street, Creative City, CC 12345</p>
            </div>
        </div>
        
        <div class="contact-item">
            <i class="fas fa-phone"></i>
            <div>
                <h4>Phone</h4>
                <p>+1 (555) 123-4567</p>
            </div>
        </div>
        
        <div class="contact-item">
            <i class="fas fa-envelope"></i>
            <div>
                <h4>Email</h4>
                <p>info@stationaryworld.com</p>
                <p>support@stationaryworld.com</p>
            </div>
        </div>
    `;
}

function setupContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('contactName').value.trim();
        const email = document.getElementById('contactEmail').value.trim();
        const phone = document.getElementById('contactPhone').value.trim();
        const message = document.getElementById('contactMessage').value.trim();
        
        // Validation
        if (!name || !email || !message) {
            showNotification('Please fill in all required fields', 'error');
            return;
        }
        
        if (!isValidEmail(email)) {
            showNotification('Please enter a valid email address', 'error');
            return;
        }
        
        // Save contact message
        const contactMessages = JSON.parse(localStorage.getItem('contactMessages')) || [];
        const newMessage = {
            id: Date.now(),
            name: name,
            email: email,
            phone: phone || 'Not provided',
            message: message,
            date: new Date().toISOString(),
            status: 'unread'
        };
        
        contactMessages.push(newMessage);
        localStorage.setItem('contactMessages', JSON.stringify(contactMessages));
        
        // Show success message
        showNotification('Thank you for your message! We will respond within 24 hours.', 'success');
        
        // Reset form
        contactForm.reset();
        
        // Log for demo
        console.log('Contact form submitted:', newMessage);
    });
}

// =========================
// ABOUT PAGE FUNCTIONS
// =========================
function initAboutPage() {
    updateAuthUI();
    updateCartCount();
    loadAboutContent();
    loadTeamMembers();
    loadAchievements();
    setupCommonEventListeners();
    
    // Initialize animations
    initPageAnimations();
}

function loadAboutContent() {
    const aboutContent = document.getElementById('aboutContent');
    if (!aboutContent) return;
    
    aboutContent.innerHTML = `
        <div class="about-section animate-fadeInUp">
            <h2 class="text-primary">Our Story</h2>
            <p>Stationary World was founded in 2018 with a simple mission: to provide high-quality stationary products that inspire creativity and productivity. What started as a small online store has grown into one of the leading stationary retailers, serving thousands of satisfied customers worldwide.</p>
        </div>
        
        <div class="about-section animate-fadeInUp">
            <h2 class="text-primary">Our Mission</h2>
            <p>To provide premium stationary products that inspire creativity, enhance productivity, and make everyday writing and drawing a joyful experience. We believe that the right tools can transform ordinary tasks into extraordinary experiences.</p>
        </div>
        
        <div class="about-section animate-fadeInUp">
            <h2 class="text-primary">Our Vision</h2>
            <p>To become the most trusted and innovative stationary brand globally, empowering creativity in every individual. We envision a world where everyone has access to quality tools that help them express their ideas and creativity.</p>
        </div>
    `;
}

function loadTeamMembers() {
    const teamContainer = document.getElementById('teamContainer');
    if (!teamContainer) return;
    
    const teamMembers = [
        {
            name: "Ameer Bux",
            role: "Founder & CEO",
            bio: "With over 10 years of experience in the stationary industry, Ameer founded Stationary World to fill the gap for premium quality products.",
            initial: "A"
        },
        {
            name: "Sara Khan",
            role: "Product Manager",
            bio: "Sara brings her artistic background and business acumen to curate the perfect collection for our customers.",
            initial: "S"
        },
        {
            name: "Raza Ali",
            role: "Designer",
            bio: "Raza's passion for design ensures our products are not only functional but also aesthetically pleasing.",
            initial: "R"
        }
    ];
    
    teamContainer.innerHTML = teamMembers.map(member => `
        <div class="team-card animate-fadeInUp">
            <div class="team-img">${member.initial}</div>
            <h3>${member.name}</h3>
            <p class="text-accent">${member.role}</p>
            <p class="team-bio">${member.bio}</p>
        </div>
    `).join('');
}

function loadAchievements() {
    // These could be loaded from localStorage or a database in a real app
    const achievements = {
        happyCustomers: "5000+",
        productsSold: "10000+",
        averageRating: "4.8",
        countriesServed: "50+"
    };
    
    // Update achievement counters
    Object.keys(achievements).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            animateCounter(element, achievements[key]);
        }
    });
}

function animateCounter(element, targetValue) {
    let current = 0;
    const increment = parseInt(targetValue.replace('+', '')) / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= parseInt(targetValue.replace('+', ''))) {
            clearInterval(timer);
            element.textContent = targetValue;
        } else {
            element.textContent = Math.floor(current) + (targetValue.includes('+') ? '+' : '');
        }
    }, 20);
}

// =========================
// FAQ PAGE FUNCTIONS
// =========================
function initFAQPage() {
    updateAuthUI();
    updateCartCount();
    loadFAQs();
    setupFAQSearch();
    setupFAQCategories();
    setupChatWidget();
    setupCommonEventListeners();
    
    // Initialize animations
    initPageAnimations();
}

function loadFAQs() {
    const faqList = document.getElementById('faqList');
    if (!faqList) return;
    
    const faqs = [
        {
            id: 1,
            question: "How can I place an order?",
            answer: "Simply browse our products, add items to your cart, and proceed to checkout. You'll need to create an account or login to complete your purchase. We accept all major credit cards, PayPal, and offer Cash on Delivery in select areas.",
            category: "orders"
        },
        {
            id: 2,
            question: "What payment methods do you accept?",
            answer: "We accept Visa, MasterCard, American Express, Discover, PayPal, and Cash on Delivery. All payments are processed securely through encrypted connections.",
            category: "payments"
        },
        {
            id: 3,
            question: "How long does shipping take?",
            answer: "Standard shipping takes 3-5 business days within the country. Express shipping is available for next-day delivery. International shipping times vary by location (typically 7-14 business days).",
            category: "shipping"
        },
        {
            id: 4,
            question: "Do you offer international shipping?",
            answer: "Yes, we ship to over 50 countries worldwide. Shipping costs and delivery times vary by location. You can check available shipping options at checkout.",
            category: "shipping"
        },
        {
            id: 5,
            question: "What is your return policy?",
            answer: "We offer a 30-day return policy for unused items in original packaging. Please contact our customer service for return authorization. Return shipping is free for defective items.",
            category: "returns"
        },
        {
            id: 6,
            question: "Can I track my order?",
            answer: "Yes, once your order ships, you'll receive a tracking number via email. You can track your order through our website or the carrier's website.",
            category: "orders"
        },
        {
            id: 7,
            question: "Do you offer bulk discounts?",
            answer: "Yes, we offer special pricing for bulk orders. Please contact our sales team at sales@stationaryworld.com for custom quotes.",
            category: "products"
        },
        {
            id: 8,
            question: "Are your products environmentally friendly?",
            answer: "We're committed to sustainability. Many of our products are made from recycled materials, and we use eco-friendly packaging whenever possible.",
            category: "products"
        }
    ];
    
    faqList.innerHTML = faqs.map(faq => `
        <div class="faq-item" data-category="${faq.category}">
            <div class="faq-question">
                <span>${faq.question}</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>${faq.answer}</p>
            </div>
        </div>
    `).join('');
    
    // Setup FAQ accordion
    setupFAQAccordion();
}

function setupFAQAccordion() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', () => {
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('active')) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Toggle current item
            item.classList.toggle('active');
            
            // Store last opened FAQ
            if (item.classList.contains('active')) {
                localStorage.setItem('lastOpenedFAQ', item.querySelector('.faq-question span').textContent);
            }
        });
    });
}

function setupFAQSearch() {
    const searchInput = document.getElementById('faqSearch');
    if (!searchInput) return;
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        let visibleCount = 0;
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question span').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer p').textContent.toLowerCase();
            
            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show no results message
        const noResults = document.getElementById('noResults');
        if (visibleCount === 0 && searchTerm) {
            if (!noResults) {
                const noResultsDiv = document.createElement('div');
                noResultsDiv.id = 'noResults';
                noResultsDiv.className = 'no-results';
                noResultsDiv.innerHTML = `
                    <i class="fas fa-search fa-2x mb-3"></i>
                    <h3>No results found</h3>
                    <p>Try searching with different keywords</p>
                `;
                document.querySelector('.faq-list').appendChild(noResultsDiv);
            }
        } else if (noResults) {
            noResults.remove();
        }
    });
}

function setupFAQCategories() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.dataset.category;
            filterFAQsByCategory(category);
        });
    });
    
    // Set first button as active by default
    if (categoryButtons.length > 0) {
        categoryButtons[0].classList.add('active');
    }
}

function filterFAQsByCategory(category) {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function setupChatWidget() {
    const startChatBtn = document.getElementById('startChat');
    const closeChatBtn = document.getElementById('closeChat');
    const chatWidget = document.getElementById('chatWidget');
    const sendChatBtn = document.getElementById('sendChat');
    const chatMessageInput = document.getElementById('chatMessage');
    const chatBody = document.getElementById('chatBody');
    
    if (!startChatBtn || !chatWidget) return;
    
    // Start chat
    startChatBtn.addEventListener('click', function() {
        chatWidget.classList.add('active');
        
        // Add welcome message
        if (chatBody.children.length === 0) {
            const welcomeMessage = `
                <div class="chat-message bot">
                    <div class="message-content">
                        <p>Hello! I'm your virtual assistant. How can I help you today?</p>
                    </div>
                    <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                </div>
            `;
            chatBody.innerHTML = welcomeMessage;
        }
    });
    
    // Close chat
    if (closeChatBtn) {
        closeChatBtn.addEventListener('click', function() {
            chatWidget.classList.remove('active');
        });
    }
    
    // Send message
    if (sendChatBtn && chatMessageInput) {
        sendChatBtn.addEventListener('click', sendChatMessage);
        chatMessageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendChatMessage();
            }
        });
    }
    
    function sendChatMessage() {
        const message = chatMessageInput.value.trim();
        if (!message) return;
        
        // Add user message
        const userMessage = `
            <div class="chat-message user">
                <div class="message-content">
                    <p>${message}</p>
                </div>
                <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
            </div>
        `;
        chatBody.insertAdjacentHTML('beforeend', userMessage);
        
        // Clear input
        chatMessageInput.value = '';
        
        // Scroll to bottom
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // Simulate bot response after delay
        setTimeout(() => {
            const responses = [
                "Thanks for your question! Our customer support team will get back to you shortly.",
                "I understand your concern. Let me check that for you.",
                "For account-related questions, please contact our support team at support@stationaryworld.com",
                "That's a great question! Our team is working on it and will update you soon."
            ];
            
            const randomResponse = responses[Math.floor(Math.random() * responses.length)];
            
            const botMessage = `
                <div class="chat-message bot">
                    <div class="message-content">
                        <p>${randomResponse}</p>
                    </div>
                    <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                </div>
            `;
            chatBody.insertAdjacentHTML('beforeend', botMessage);
            
            // Scroll to bottom
            chatBody.scrollTop = chatBody.scrollHeight;
        }, 1000);
    }
}

// =========================
// UTILITY FUNCTIONS
// =========================
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function initPageAnimations() {
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeInUp');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe elements with animate class
    document.querySelectorAll('.animate-fadeInUp').forEach(element => {
        observer.observe(element);
    });
}

// =========================
// UPDATE MAIN INITIALIZATION
// =========================
function initPage() {
    updateAuthUI();
    updateCartCount();
    
    const path = window.location.pathname;
    const page = path.split('/').pop().split('.')[0] || 'home';
    
    switch (page) {
        case 'home':
            initHomePage();
            break;
        case 'products':
            initProductsPage();
            break;
        case 'login':
            initLoginPage();
            break;
        case 'register':
            initRegisterPage();
            break;
        case 'dashboard':
            initDashboardPage();
            break;
        case 'cart':
            initCartPage();
            break;
        case 'payment':
            initPaymentPage();
            break;
        case 'profile':
            initProfilePage();
            break;
        case 'contact':
            initContactPage();
            break;
        case 'about':
            initAboutPage();
            break;
        case 'faq':
            initFAQPage();
            break;
        default:
            initHomePage();
    }
    
    setupCommonEventListeners();
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', initPage);
const userProfile = document.getElementById("userProfile");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");

if(userProfile){
    userProfile.onclick = () => {
        sidebar.classList.add("active");
        overlay.classList.add("active");
    };
}
if(overlay){
    overlay.onclick = () => {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    };
}