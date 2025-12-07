<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Page with AJAX Results</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --light-bg: #f8f9fa;
            --dark-bg: #343a40;
            --success-color: #28a745;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            padding-bottom: 40px;
        }
        
        .search-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .search-box {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }
        
        .search-input-group {
            position: relative;
        }
        
        .search-input-group .form-control {
            padding-left: 3rem;
            height: 55px;
            font-size: 1.1rem;
            border: 2px solid #e1e5eb;
            border-radius: 8px;
        }
        
        .search-input-group .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(74, 111, 165, 0.25);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.2rem;
            z-index: 5;
        }
        
        .search-btn {
            height: 55px;
            font-weight: 600;
            padding: 0 2rem;
            background-color: var(--primary-color);
            border: none;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .results-container {
            display: none;
        }
        
        .result-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--primary-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .result-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .result-meta {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .result-content {
            color: #495057;
            line-height: 1.6;
        }
        
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        
        .no-results {
            display: none;
            text-align: center;
            padding: 3rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .result-count {
            background-color: var(--light-bg);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            display: inline-block;
        }
        
        .search-suggestions {
            margin-top: 1rem;
        }
        
        .suggestion-tag {
            display: inline-block;
            background-color: #e9ecef;
            padding: 0.3rem 0.8rem;
            margin: 0.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .suggestion-tag:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .recent-searches {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #dee2e6;
        }
        
        .recent-search-item {
            display: inline-block;
            background-color: #f1f3f5;
            padding: 0.4rem 1rem;
            margin: 0.2rem;
            border-radius: 20px;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .recent-search-item:hover {
            background-color: #e2e6ea;
        }
        
        footer {
            margin-top: 3rem;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .search-header {
                padding: 2rem 0;
            }
            
            .search-box {
                padding: 1.5rem;
            }
            
            .search-btn {
                width: 100%;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="search-header">
        <div class="container">
            <h1 class="text-center mb-3"><i class="fas fa-search me-2"></i>Advanced Search</h1>
            <p class="text-center mb-0">Search through our database using the input field below. Results will appear instantly via AJAX.</p>
        </div>
    </header>
    
    <!-- Main Container -->
    <div class="container">
        <!-- Search Box -->
        <div class="search-container">
            <div class="search-box">
                <h3 class="mb-4">What are you looking for?</h3>
                <div class="search-input-group mb-3">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Enter your search term...">
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button class="btn search-btn me-md-2" id="searchButton">
                        <i class="fas fa-search me-2"></i>Search
                    </button>
                    <button class="btn btn-outline-secondary" id="clearButton">
                        <i class="fas fa-times me-2"></i>Clear
                    </button>
                </div>
                
                <!-- Search Suggestions -->
                <div class="search-suggestions">
                    <p class="text-muted mb-2">Try searching for:</p>
                    <div>
                        <span class="suggestion-tag" data-search="web development">web development</span>
                        <span class="suggestion-tag" data-search="responsive design">responsive design</span>
                        <span class="suggestion-tag" data-search="JavaScript frameworks">JavaScript frameworks</span>
                        <span class="suggestion-tag" data-search="data visualization">data visualization</span>
                        <span class="suggestion-tag" data-search="mobile applications">mobile applications</span>
                    </div>
                </div>
            </div>
            
            <!-- Recent Searches -->
            <div class="recent-searches">
                <h6 class="mb-3">Recent Searches:</h6>
                <div id="recentSearchesList">
                    <!-- Recent searches will be added here dynamically -->
                </div>
            </div>
            
            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Searching our database...</p>
            </div>
            
            <!-- Results Container -->
            <div id="resultsContainer" class="results-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Search Results</h3>
                    <span class="result-count" id="resultCount">0 results</span>
                </div>
                <div id="resultsList">
                    <!-- Results will be inserted here -->
                </div>
            </div>
            
            <!-- No Results Message -->
            <div class="no-results" id="noResultsMessage">
                <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                <h4>No results found</h4>
                <p class="text-muted">Try different keywords or check your spelling.</p>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="container mt-5">
        <p>Search Page with AJAX Results &copy; 2023 | Built with Bootstrap 5 & jQuery</p>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Sample data for search results
            const sampleData = [
                {
                    id: 1,
                    title: "Introduction to Web Development",
                    content: "Web development is the work involved in developing a website for the Internet or an intranet. It can range from developing a simple single static page to complex web applications.",
                    category: "Web Development",
                    date: "2023-10-15",
                    author: "John Doe"
                },
                {
                    id: 2,
                    title: "Responsive Design Principles",
                    content: "Responsive web design makes web pages render well on a variety of devices and window or screen sizes. It uses flexible layouts, flexible images, and CSS media queries.",
                    category: "Design",
                    date: "2023-09-22",
                    author: "Jane Smith"
                },
                {
                    id: 3,
                    title: "JavaScript Frameworks Comparison",
                    content: "There are many JavaScript frameworks available today, each with its own strengths. React, Angular, and Vue.js are among the most popular for building interactive user interfaces.",
                    category: "JavaScript",
                    date: "2023-08-30",
                    author: "Alex Johnson"
                },
                {
                    id: 4,
                    title: "Data Visualization with D3.js",
                    content: "D3.js is a JavaScript library for producing dynamic, interactive data visualizations in web browsers. It makes use of HTML, SVG, and CSS to bring data to life.",
                    category: "Data Science",
                    date: "2023-10-05",
                    author: "Sam Wilson"
                },
                {
                    id: 5,
                    title: "Building Mobile Applications with React Native",
                    content: "React Native is an open-source UI software framework used to develop applications for Android, iOS, and other platforms. It allows developers to use React along with native platform capabilities.",
                    category: "Mobile Development",
                    date: "2023-09-12",
                    author: "Maria Garcia"
                },
                {
                    id: 6,
                    title: "CSS Grid vs Flexbox",
                    content: "CSS Grid Layout and Flexbox are both CSS layout modules that can be used to create complex web layouts. While Flexbox is designed for one-dimensional layouts, Grid is designed for two-dimensional layouts.",
                    category: "CSS",
                    date: "2023-07-18",
                    author: "Robert Chen"
                },
                {
                    id: 7,
                    title: "Backend Development with Node.js",
                    content: "Node.js is a JavaScript runtime built on Chrome's V8 JavaScript engine. It allows developers to use JavaScript for server-side scripting and running backend services.",
                    category: "Backend Development",
                    date: "2023-10-28",
                    author: "Lisa Wang"
                },
                {
                    id: 8,
                    title: "Progressive Web Apps (PWA)",
                    content: "Progressive Web Apps are web applications that are regular web pages but can appear to the user like traditional applications. They work offline, can be installed on device home screens, and send push notifications.",
                    category: "Web Development",
                    date: "2023-08-05",
                    author: "David Miller"
                }
            ];
            
            // Recent searches from localStorage
            let recentSearches = JSON.parse(localStorage.getItem('recentSearches')) || [];
            
            // Display recent searches
            function displayRecentSearches() {
                const recentSearchesList = $('#recentSearchesList');
                recentSearchesList.empty();
                
                // Show only the last 5 searches
                const lastFiveSearches = recentSearches.slice(0, 5);
                
                lastFiveSearches.forEach(searchTerm => {
                    recentSearchesList.append(
                        `<span class="recent-search-item" data-search="${searchTerm}">${searchTerm}</span>`
                    );
                });
            }
            
            // Initialize recent searches display
            displayRecentSearches();
            
            // Search function
            function performSearch(searchTerm) {
                // Show loading spinner
                $('#loadingSpinner').show();
                $('#resultsContainer').hide();
                $('#noResultsMessage').hide();
                
                // Simulate AJAX delay
                setTimeout(function() {
                    // Filter sample data based on search term
                    const filteredResults = sampleData.filter(item => {
                        const searchText = searchTerm.toLowerCase();
                        return (
                            item.title.toLowerCase().includes(searchText) ||
                            item.content.toLowerCase().includes(searchText) ||
                            item.category.toLowerCase().includes(searchText) ||
                            item.author.toLowerCase().includes(searchText)
                        );
                    });
                    
                    // Hide loading spinner
                    $('#loadingSpinner').hide();
                    
                    // Display results
                    displayResults(filteredResults, searchTerm);
                    
                    // Save to recent searches
                    if (searchTerm.trim() !== '') {
                        // Remove if already exists
                        recentSearches = recentSearches.filter(term => term !== searchTerm);
                        // Add to beginning
                        recentSearches.unshift(searchTerm);
                        // Keep only last 10 searches
                        if (recentSearches.length > 10) {
                            recentSearches = recentSearches.slice(0, 10);
                        }
                        
                        // Save to localStorage
                        localStorage.setItem('recentSearches', JSON.stringify(recentSearches));
                        displayRecentSearches();
                    }
                }, 800); // Simulate network delay
            }
            
            // Display search results
            function displayResults(results, searchTerm) {
                const resultsList = $('#resultsList');
                resultsList.empty();
                
                if (results.length > 0) {
                    // Update result count
                    $('#resultCount').text(`${results.length} result${results.length !== 1 ? 's' : ''} for "${searchTerm}"`);
                    
                    // Add results to the page
                    results.forEach(result => {
                        const resultElement = `
                            <div class="result-card">
                                <h4 class="result-title">${result.title}</h4>
                                <div class="result-meta">
                                    <span class="me-3"><i class="fas fa-tag me-1"></i> ${result.category}</span>
                                    <span class="me-3"><i class="fas fa-user me-1"></i> ${result.author}</span>
                                    <span><i class="fas fa-calendar me-1"></i> ${result.date}</span>
                                </div>
                                <div class="result-content">
                                    ${result.content}
                                </div>
                            </div>
                        `;
                        resultsList.append(resultElement);
                    });
                    
                    $('#resultsContainer').show();
                    $('#noResultsMessage').hide();
                } else {
                    $('#resultsContainer').hide();
                    $('#noResultsMessage').show();
                }
            }
            
            // Search button click event
            $('#searchButton').click(function() {
                const searchTerm = $('#searchInput').val().trim();
                
                if (searchTerm === '') {
                    $('#searchInput').focus();
                    return;
                }
                
                performSearch(searchTerm);
            });
            
            // Enter key event in search input
            $('#searchInput').keypress(function(e) {
                if (e.which === 13) { // Enter key
                    $('#searchButton').click();
                }
            });
            
            // Clear button click event
            $('#clearButton').click(function() {
                $('#searchInput').val('');
                $('#resultsContainer').hide();
                $('#noResultsMessage').hide();
                $('#loadingSpinner').hide();
                $('#searchInput').focus();
            });
            
            // Suggestion tag click event
            $('.suggestion-tag').click(function() {
                const searchTerm = $(this).data('search');
                $('#searchInput').val(searchTerm);
                performSearch(searchTerm);
            });
            
            // Recent search item click event
            $(document).on('click', '.recent-search-item', function() {
                const searchTerm = $(this).data('search');
                $('#searchInput').val(searchTerm);
                performSearch(searchTerm);
            });
            
            // Perform a default search on page load
            performSearch("web development");
        });
    </script>
</body>
</html>