<?php
session_start();
require_once 'config/database.php';

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
$userRole = $isLoggedIn ? ($_SESSION['role'] ?? 'guest') : 'guest';
$userName = $isLoggedIn ? ($_SESSION['name'] ?? $username) : '';

// Get stats for dashboard
$data = DatabaseConfig::getSampleData();
$stats = [
    'total_books' => count($data['books']),
    'total_authors' => count($data['authors']),
    'total_users' => count($data['users']),
    'active_loans' => count(array_filter($data['loans'], fn($loan) => !$loan['returned']))
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraFlow - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-stream"></i>
                    </div>
                    <div class="logo-text">
                        <h1>LibraFlow</h1>
                        <span>Library Management System</span>
                    </div>
                </div>
                <nav class="nav">
                    <?php if($isLoggedIn): ?>
                        <div class="user-menu">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="user-info">
                                <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                                <span class="user-role"><?php echo ucfirst($userRole); ?></span>
                            </div>
                            <div class="dropdown">
                                <a href="login.php?action=logout" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Stats -->
            <?php if($isLoggedIn): ?>
            <section class="dashboard-stats">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon book">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_books']; ?></h3>
                            <p>Total Books</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon author">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_authors']; ?></h3>
                            <p>Authors</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon user">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_users']; ?></h3>
                            <p>Users</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon loan">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['active_loans']; ?></h3>
                            <p>Active Loans</p>
                        </div>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- Hero Section -->
            <section class="hero">
                <div class="hero-content">
                    <h2>Streamline Your Library Management</h2>
                    <p>Powerful REST API for modern library systems with real-time analytics and seamless integration</p>
                    <div class="hero-features">
                        <div class="feature">
                            <i class="fas fa-bolt"></i>
                            <span>Fast & Efficient</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure & Reliable</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-expand"></i>
                            <span>Fully Scalable</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- API Modules -->
            <section class="api-modules">
                <div class="section-header">
                    <h2><i class="fas fa-cubes"></i> API Modules</h2>
                    <p>Complete suite of endpoints for comprehensive library management</p>
                </div>

                <div class="modules-grid">
                    <!-- Book Module -->
                    <div class="module-card" data-module="books">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3>Book Management</h3>
                            <span class="module-badge">6 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/books')">
                                    <span class="method get">GET</span>
                                    <code>/api/books</code>
                                    <span class="endpoint-desc">Get all books</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/books/1')">
                                    <span class="method get">GET</span>
                                    <code>/api/books/:id</code>
                                    <span class="endpoint-desc">Get book by ID</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/books', 'Create Book')">
                                    <span class="method post">POST</span>
                                    <code>/api/books</code>
                                    <span class="endpoint-desc">Create new book</span>
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('PUT', '/api/books/1', 'Update Book')">
                                    <span class="method put">PUT</span>
                                    <code>/api/books/:id</code>
                                    <span class="endpoint-desc">Update book</span>
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('DELETE', '/api/books/1', 'Delete Book')">
                                    <span class="method delete">DELETE</span>
                                    <code>/api/books/:id</code>
                                    <span class="endpoint-desc">Delete book</span>
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Author Module -->
                    <div class="module-card" data-module="authors">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <h3>Author Management</h3>
                            <span class="module-badge">5 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/authors')">
                                    <span class="method get">GET</span>
                                    <code>/api/author</code>
                                    <span class="endpoint-desc">Get all authors</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/authors/1')">
                                    <span class="method get">GET</span>
                                    <code>/api/author/:id</code>
                                    <span class="endpoint-desc">Get author by ID</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/author', 'Create Author')">
                                    <span class="method post">POST</span>
                                    <code>/api/author</code>
                                    <span class="endpoint-desc">Create new author</span>
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('PUT', '/api/author/1', 'Update Author')">
                                    <span class="method put">PUT</span>
                                    <code>/api/author/:id</code>
                                    <span class="endpoint-desc">Update author</span>
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('DELETE', '/api/author/1', 'Delete Author')">
                                    <span class="method delete">DELETE</span>
                                    <code>/api/author/:id</code>
                                    <span class="endpoint-desc">Delete author</span>
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Module -->
                    <div class="module-card" data-module="users">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>User Management</h3>
                            <span class="module-badge">5 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/users')">
                                    <span class="method get">GET</span>
                                    <code>/api/users</code>
                                    <span class="endpoint-desc">Get all users</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/users/register', 'Register User')">
                                    <span class="method post">POST</span>
                                    <code>/api/users/register</code>
                                    <span class="endpoint-desc">Register user</span>
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/users/login', 'User Login')">
                                    <span class="method post">POST</span>
                                    <code>/api/users/login</code>
                                    <span class="endpoint-desc">User login</span>
                                    <i class="fas fa-sign-in-alt"></i>
                                </div>
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/users/1')">
                                    <span class="method get">GET</span>
                                    <code>/api/users/:id</code>
                                    <span class="endpoint-desc">Get user by ID</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showUploadModal('profile')">
                                    <span class="method post">POST</span>
                                    <code>/api/users/:id/upload-profile</code>
                                    <span class="endpoint-desc">Upload profile</span>
                                    <i class="fas fa-upload"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loan Module -->
                    <div class="module-card" data-module="loans">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <h3>Loan Management</h3>
                            <span class="module-badge">4 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/loans')">
                                    <span class="method get">GET</span>
                                    <code>/api/loans</code>
                                    <span class="endpoint-desc">Get all loans</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/loans', 'Create Loan')">
                                    <span class="method post">POST</span>
                                    <code>/api/loans</code>
                                    <span class="endpoint-desc">Create loan</span>
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/loans/1')">
                                    <span class="method get">GET</span>
                                    <code>/api/loans/:id</code>
                                    <span class="endpoint-desc">Get loan by ID</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('PUT', '/api/loans/1', 'Return Book')">
                                    <span class="method put">PUT</span>
                                    <code>/api/loans/:id</code>
                                    <span class="endpoint-desc">Return book</span>
                                    <i class="fas fa-undo"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Review Module -->
                    <div class="module-card" data-module="reviews">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3>Review System</h3>
                            <span class="module-badge">4 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="testEndpoint('GET', '/library-management/api/reviews')">
                                    <span class="method get">GET</span>
                                    <code>/api/books/:id/reviews</code>
                                    <span class="endpoint-desc">Get book reviews</span>
                                    <i class="fas fa-play"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('POST', '/api/books/1/reviews', 'Add Review')">
                                    <span class="method post">POST</span>
                                    <code>/api/books/:id/reviews</code>
                                    <span class="endpoint-desc">Add review</span>
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('PUT', '/api/books/1/reviews/1', 'Edit Review')">
                                    <span class="method put">PUT</span>
                                    <code>/api/books/:id/reviews/:reviewId</code>
                                    <span class="endpoint-desc">Edit review</span>
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="endpoint-item" onclick="showEndpointModal('DELETE', '/api/books/1/reviews/1', 'Delete Review')">
                                    <span class="method delete">DELETE</span>
                                    <code>/api/books/:id/reviews/:reviewId</code>
                                    <span class="endpoint-desc">Delete review</span>
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Module -->
                    <div class="module-card" data-module="upload">
                        <div class="module-header">
                            <div class="module-icon">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h3>File Upload</h3>
                            <span class="module-badge">2 endpoints</span>
                        </div>
                        <div class="module-content">
                            <div class="endpoint-list">
                                <div class="endpoint-item" onclick="showUploadModal('book')">
                                    <span class="method post">POST</span>
                                    <code>/api/book/:id/upload-cover</code>
                                    <span class="endpoint-desc">Upload book cover</span>
                                    <i class="fas fa-upload"></i>
                                </div>
                                <div class="endpoint-item" onclick="showUploadModal('profile')">
                                    <span class="method post">POST</span>
                                    <code>/api/users/:id/upload-profile</code>
                                    <span class="endpoint-desc">Upload profile</span>
                                    <i class="fas fa-upload"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- API Console -->
            <section class="api-console">
                <div class="console-header">
                    <h3><i class="fas fa-terminal"></i> API Testing Console</h3>
                    <div class="console-actions">
                        <button class="btn btn-outline" onclick="clearConsole()">
                            <i class="fas fa-broom"></i> Clear
                        </button>
                        <button class="btn btn-outline" onclick="exportResults()">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="console-panel">
                    <div class="request-panel">
                        <div class="request-controls">
                            <select id="httpMethod" class="method-select">
                                <option value="GET">GET</option>
                                <option value="POST">POST</option>
                                <option value="PUT">PUT</option>
                                <option value="DELETE">DELETE</option>
                            </select>
                            <input type="text" id="endpointUrl" class="url-input" 
                                   placeholder="/api/books" value="/library-management/api/books">
                            <button onclick="sendRequest()" class="btn btn-primary send-btn">
                                <i class="fas fa-paper-plane"></i> Send
                            </button>
                        </div>
                        <div class="request-body" id="requestBody" style="display: none;">
                            <textarea id="bodyContent" placeholder='{"key": "value"}'></textarea>
                        </div>
                    </div>
                    <div class="response-panel">
                        <div class="response-header">
                            <span>Response</span>
                            <div class="response-info">
                                Status: <span id="statusCode" class="status-default">-</span>
                                • Time: <span id="responseTime">-</span>ms
                                • Size: <span id="responseSize">-</span>
                            </div>
                        </div>
                        <div class="response-body">
                            <pre id="apiResult"><code class="json">// Response will appear here</code></pre>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Loading Overlay -->
    <div id="loading" class="loading-overlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Processing Request</p>
        </div>
    </div>

    <!-- Endpoint Modal -->
    <div id="endpointModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Create Resource</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div id="modalContent">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
        </div>
    </div>

    <script>
    // API Testing Functions
    async function testEndpoint(method, endpoint) {
        document.getElementById('httpMethod').value = method;
        document.getElementById('endpointUrl').value = endpoint;
        await sendRequest();
    }

    function showEndpointModal(method, endpoint, title) {
        document.getElementById('modalTitle').textContent = title;
        const modalContent = document.getElementById('modalContent');
        
        const sampleData = {
            'POST /api/books': {title: "New Book", author: "Author Name", isbn: "123-4567890123", published_year: 2024, genre: "Fiction"},
            'POST /api/author': {name: "Author Name", nationality: "Country", birth_year: 1980},
            'POST /api/users/register': {username: "newuser", email: "user@example.com", password: "password123"},
            'POST /api/users/login': {username: "user", password: "password123"},
            'POST /api/loans': {user_id: 1, book_id: 1},
            'POST /api/books/1/reviews': {user_id: 1, rating: 5, comment: "Great book!"},
            'PUT /api/books/1': {title: "Updated Book Title", author: "Updated Author"},
            'PUT /api/author/1': {name: "Updated Author Name", nationality: "Updated Country"},
            'PUT /api/loans/1': {returned: true},
            'PUT /api/books/1/reviews/1': {rating: 4, comment: "Updated review comment"},
            'DELETE /api/books/1': {},
            'DELETE /api/author/1': {},
            'DELETE /api/books/1/reviews/1': {}
        };

        const key = method + ' ' + endpoint;
        const data = sampleData[key] || {};
        
        modalContent.innerHTML = `
            <div class="modal-endpoint">
                <div class="endpoint-info">
                    <span class="method ${method.toLowerCase()}">${method}</span>
                    <code>${endpoint}</code>
                </div>
                <div class="sample-data">
                    <h4>Sample Request Body:</h4>
                    <pre><code class="json">${JSON.stringify(data, null, 2)}</code></pre>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="testEndpointWithBody('${method}', '${endpoint}', ${JSON.stringify(data)})">
                        Test Endpoint
                    </button>
                </div>
            </div>
        `;
        
        document.getElementById('endpointModal').style.display = 'block';
    }

    async function testEndpointWithBody(method, endpoint, bodyData) {
        document.getElementById('httpMethod').value = method;
        document.getElementById('endpointUrl').value = endpoint;
        
        if (['POST', 'PUT'].includes(method)) {
            document.getElementById('requestBody').style.display = 'block';
            document.getElementById('bodyContent').value = JSON.stringify(bodyData, null, 2);
        }
        
        closeModal();
        await sendRequest();
    }

    function showUploadModal(type) {
        document.getElementById('modalTitle').textContent = `Upload ${type === 'book' ? 'Book Cover' : 'Profile Picture'}`;
        const modalContent = document.getElementById('modalContent');
        
        modalContent.innerHTML = `
            <div class="upload-modal">
                <div class="upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag & drop your file here</p>
                    <span>or</span>
                    <button class="btn btn-primary" onclick="document.getElementById('fileInput').click()">Browse Files</button>
                    <input type="file" id="fileInput" style="display: none" accept="image/*">
                    <small>Supported formats: JPG, PNG, GIF (Max 5MB)</small>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="simulateUpload('${type}')">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                </div>
            </div>
        `;
        
        document.getElementById('endpointModal').style.display = 'block';
    }

    function simulateUpload(type) {
        showNotification(`${type === 'book' ? 'Book cover' : 'Profile picture'} uploaded successfully!`, 'success');
        closeModal();
    }

    function closeModal() {
        document.getElementById('endpointModal').style.display = 'none';
    }

    // Request handling
    document.getElementById('httpMethod').addEventListener('change', function() {
        const bodyPanel = document.getElementById('requestBody');
        bodyPanel.style.display = this.value === 'GET' ? 'none' : 'block';
    });

    async function sendRequest() {
        const method = document.getElementById('httpMethod').value;
        const endpoint = document.getElementById('endpointUrl').value;
        const bodyContent = document.getElementById('bodyContent').value;
        
        showLoading();
        
        const startTime = performance.now();
        
        try {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                }
            };
            
            if (['POST', 'PUT'].includes(method) && bodyContent) {
                try {
                    options.body = JSON.stringify(JSON.parse(bodyContent));
                } catch (e) {
                    options.body = bodyContent;
                }
            }
            
            const response = await fetch(endpoint, options);
            const endTime = performance.now();
            const responseTime = Math.round(endTime - startTime);
            
            const data = await response.json();
            const responseSize = new Blob([JSON.stringify(data)]).size;
            
            // Update UI
            document.getElementById('statusCode').textContent = response.status;
            document.getElementById('statusCode').className = response.status === 200 ? 'status-success' : 'status-error';
            document.getElementById('responseTime').textContent = responseTime;
            document.getElementById('responseSize').textContent = responseSize + ' bytes';
            
            // Format and display response
            const formattedJson = JSON.stringify(data, null, 2);
            document.getElementById('apiResult').innerHTML = `<code class="json">${formattedJson}</code>`;
            
        } catch (error) {
            document.getElementById('statusCode').textContent = 'Error';
            document.getElementById('statusCode').className = 'status-error';
            document.getElementById('apiResult').innerHTML = `<code class="error">Network Error: ${error.message}</code>`;
        }
        
        hideLoading();
    }

    function clearConsole() {
        document.getElementById('apiResult').innerHTML = '<code class="json">// Response will appear here</code>';
        document.getElementById('statusCode').textContent = '-';
        document.getElementById('statusCode').className = 'status-default';
        document.getElementById('responseTime').textContent = '-';
        document.getElementById('responseSize').textContent = '-';
        document.getElementById('bodyContent').value = '';
    }

    function exportResults() {
        const data = document.getElementById('apiResult').textContent;
        const blob = new Blob([data], {type: 'application/json'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'api-response.json';
        a.click();
        URL.revokeObjectURL(url);
        showNotification('Response exported successfully!', 'success');
    }

    function showLoading() {
        document.getElementById('loading').style.display = 'flex';
    }

    function hideLoading() {
        document.getElementById('loading').style.display = 'none';
    }

    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check' : 'info'}-circle"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.remove()">&times;</button>
        `;
        
        // Add styles for notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#10b981' : '#6366f1'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 3000);
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('endpointModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Show request body for non-GET methods
        const method = document.getElementById('httpMethod').value;
        if (method !== 'GET') {
            document.getElementById('requestBody').style.display = 'block';
        }
    });
    </script>
</body>
</html>