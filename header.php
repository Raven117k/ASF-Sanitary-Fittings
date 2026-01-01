<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/assets/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">

    <!-- INLINE STYLES FOR CRITICAL CSS -->
    <style>
    /* Logo logic */
    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        height: 50px;
    }

    .logo img {
        height: 100%;
        width: auto;
        max-height: 50px;
        object-fit: contain;
    }

    @media (max-width: 768px) {
        .logo img {
            max-height: 40px;
        }
    }

    /* Desktop Dropdown Hover - FIXED */
    @media (min-width: 768px) {
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 1rem;
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            list-style: none;
            margin: 0;
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            display: block !important;
        }

        .dropdown-menu li {
            margin-bottom: 0.5rem;
        }

        .dropdown-menu li:last-child {
            margin-bottom: 0;
        }

        .dropdown-item {
            color: #333;
            text-decoration: none;
            padding: 0.5rem;
            display: block;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #007bff;
        }
    }
</style>
    <style>
        /* =========================================
   NEW MOBILE NAVBAR CSS (Add to bottom)
   ========================================= */

        /* 1. The Toggle Button in Main Header */
        .mobile-toggle-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--brand-deep, #333);
            cursor: pointer;
            padding: 5px 10px;
            transition: color 0.3s;
        }

        .mobile-toggle-btn:hover {
            color: var(--brand-primary, #007bff);
        }

        /* 2. The Dark Overlay */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(2px);
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* 3. The Sliding Drawer */
        .mobile-menu-drawer {
            position: fixed;
            top: 0;
            left: -100%;
            /* Hidden by default */
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background: #ffffff;
            z-index: 9999;
            transition: left 0.4s cubic-bezier(0.77, 0, 0.175, 1);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .mobile-menu-drawer.active {
            left: 0;
        }

        /* 4. Drawer Header */
        .drawer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem;
            border-bottom: 1px solid #eee;
            background-color: #f8f9fa;
        }

        .drawer-title {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--brand-deep, #333);
        }

        .drawer-close-btn {
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #666;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .drawer-close-btn:hover {
            background-color: #eee;
            color: #d00;
        }

        /* 5. List Styling */
        .drawer-content {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0;
        }

        .mobile-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mobile-list li {
            border-bottom: 1px solid #f5f5f5;
        }

        /* Links */
        .mobile-link {
            display: block;
            padding: 1rem 1.5rem;
            color: var(--brand-dark, #333);
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: 0.2s;
        }

        .mobile-link:hover {
            background-color: var(--brand-light, #f0f8ff);
            color: var(--brand-primary, #007bff);
        }

        /* 6. Dropdown Logic */
        .mobile-dropdown-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-right: 1rem;
            /* Space for arrow */
        }

        /* Make the text link take available space */
        .mobile-dropdown-header a {
            flex-grow: 1;
        }

        /* The Arrow Button */
        .dropdown-arrow-btn {
            background: none;
            border: none;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #888;
            transition: transform 0.3s ease;
        }

        .dropdown-arrow-btn i {
            font-size: 0.9rem;
        }

        /* Rotate arrow when active */
        .mobile-item.active .dropdown-arrow-btn {
            transform: rotate(180deg);
            color: var(--brand-primary, #007bff);
        }

        /* 7. The Sub Menu (Animated Height) */
        .mobile-sub-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: #fcfcfc;
            overflow: hidden;
            max-height: 0;
            /* Closed by default */
            transition: max-height 0.4s ease-in-out;
            /* Smooth Slide */
        }

        /* Open State */
        .mobile-item.active .mobile-sub-menu {
            max-height: 500px;
            /* Enough height to show content */
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        /* Sub Menu Links */
        .mobile-sub-menu li a {
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            /* Indented */
            font-size: 0.95rem;
            color: #666;
            display: block;
            text-decoration: none;
        }

        .mobile-sub-menu li a:hover {
            color: var(--brand-primary, #007bff);
            background-color: #fff;
            padding-left: 2.8rem;
            /* Slight nudge effect */
            transition: all 0.2s;
        }

        /* Responsive Hide Desktop/Mobile */
        @media (min-width: 992px) {

            .mobile-menu-overlay,
            .mobile-menu-drawer,
            .mobile-toggle-btn {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <img src="./assets/images/logo.PNG" alt="Logo">
                </a>

                <!-- Desktop Navigation (Hidden on Mobile) -->
                <nav class="desktop-nav d-none d-md-block">
                    <ul class="nav-menu">
                        <li><a href="index.php" class="nav-link">Home</a></li>
                        <li class="dropdown">
                            <a href="products.php" class="nav-link dropdown-toggle">Products</a>
                            <ul class="dropdown-menu">
                                <li><a href="bathroom-set.php" class="dropdown-item">Bathroom</a></li>
                                <li><a href="kitchen-set.php" class="dropdown-item">Kitchen</a></li>
                            </ul>
                        </li>
                        <li><a href="customer-service.php" class="nav-link">Customer Service</a></li>
                        <li><a href="about.php" class="nav-link">About</a></li>
                        <li><a href="contact.php" class="nav-link">Contact</a></li>
                    </ul>
                </nav>

                <!-- Mobile Toggle Button (Visible on Mobile) -->
                <button class="mobile-toggle-btn d-md-none" id="mobileMenuOpen">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- NEW MOBILE NAVIGATION OVERLAY -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- NEW MOBILE NAVIGATION DRAWER -->
    <div class="mobile-menu-drawer" id="mobileMenuDrawer">

        <!-- Header inside Drawer -->
        <div class="drawer-header">
            <span class="drawer-title">Menu</span>
            <button class="drawer-close-btn" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Scrollable Content -->
        <div class="drawer-content">
            <ul class="mobile-list">
                <!-- Regular Link -->
                <li><a href="index.php" class="mobile-link">Home</a></li>

                <!-- Dropdown Item -->
                <!-- Note: We add 'has-dropdown' class here -->
                <li class="mobile-item has-dropdown">
                    <!-- The Toggle Header -->
                    <div class="mobile-dropdown-header">
                        <a href="products.php" class="mobile-link">Products</a>
                        <button class="dropdown-arrow-btn" aria-label="Toggle Submenu">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>

                    <!-- The Sub Menu -->
                    <ul class="mobile-sub-menu">
                        <li><a href="bathroom-set.php">Bathroom</a></li>
                        <li><a href="kitchen-set.php">Kitchen</a></li>
                    </ul>
                </li>

                <li><a href="customer-service.php" class="mobile-link">Customer Service</a></li>
                <li><a href="about.php" class="mobile-link">About</a></li>
                <li><a href="contact.php" class="mobile-link">Contact</a></li>
            </ul>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const openBtn = document.getElementById('mobileMenuOpen');
            const closeBtn = document.getElementById('mobileMenuClose');
            const overlay = document.getElementById('mobileMenuOverlay');
            const drawer = document.getElementById('mobileMenuDrawer');

            // 1. Open Menu
            if (openBtn) {
                openBtn.addEventListener('click', () => {
                    drawer.classList.add('active');
                    overlay.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                });
            }

            // 2. Close Menu Helper
            function closeMenu() {
                drawer.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (closeBtn) closeBtn.addEventListener('click', closeMenu);
            if (overlay) overlay.addEventListener('click', closeMenu);

            // 3. Handle Dropdowns (Accordion Style)
            const dropdownArrows = document.querySelectorAll('.dropdown-arrow-btn');

            dropdownArrows.forEach(arrow => {
                arrow.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Find the parent Li
                    const parentLi = this.closest('.has-dropdown');

                    // Check if currently active
                    const isActive = parentLi.classList.contains('active');

                    // Optional: Close all other dropdowns (Accordion behavior)
                    document.querySelectorAll('.mobile-item.has-dropdown').forEach(item => {
                        item.classList.remove('active');
                    });

                    // If it wasn't active before, make it active now
                    if (!isActive) {
                        parentLi.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>

</html>