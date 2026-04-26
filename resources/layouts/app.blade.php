<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Parkir Kampus UMI Medan - @yield('title')</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-animation .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            animation: float 20s infinite;
        }

        .bg-animation .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation-duration: 15s;
        }

        .bg-animation .circle:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: 50px;
            left: -50px;
            animation-duration: 25s;
            animation-delay: 2s;
        }

        .bg-animation .circle:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 200px;
            right: 100px;
            animation-duration: 20s;
            animation-delay: 5s;
        }

        .bg-animation .circle:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 40%;
            left: 20%;
            animation-duration: 18s;
            animation-delay: 1s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }

        /* SIDEBAR STYLES - Glassmorphism */
        #sidebar {
            width: 280px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            color: #fff;
            transition: all 0.3s ease;
            z-index: 1000;
            border-right: 1px solid rgba(255,255,255,0.2);
            box-shadow: 4px 0 30px rgba(0,0,0,0.1);
        }

        #sidebar .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        #sidebar .sidebar-header h3 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        #sidebar .sidebar-header h3 i {
            margin-right: 8px;
            font-size: 1.8rem;
        }

        #sidebar .sidebar-header p {
            font-size: 0.75rem;
            opacity: 0.8;
            margin-bottom: 0;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li {
            padding: 0 15px;
            margin-bottom: 8px;
        }

        #sidebar ul li a {
            padding: 12px 18px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            gap: 12px;
        }

        #sidebar ul li a i {
            width: 24px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        #sidebar ul li a:hover {
            background: rgba(255,255,255,0.15);
            transform: translateX(5px);
            color: white;
        }

        #sidebar ul li a:hover i {
            transform: scale(1.1);
        }

        #sidebar ul li.active a {
            background: rgba(255,255,255,0.2);
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Badge untuk menu */
        .menu-badge {
            background: rgba(255,255,255,0.2);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            margin-left: auto;
        }

        /* CONTENT STYLES */
        #content {
            width: 100%;
            margin-left: 280px;
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        /* NAVBAR STYLES - Glassmorphism */
        .navbar-custom {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .toggle-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 18px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            backdrop-filter: blur(5px);
        }

        .toggle-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .date-time {
            text-align: right;
            color: white;
        }

        .date-time .date {
            font-size: 0.7rem;
            opacity: 0.8;
        }

        .date-time .time {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info .avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #764ba2;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(255,255,255,0.5);
        }

        .user-info .avatar:hover {
            transform: scale(1.1);
            border-color: white;
        }

        /* MAIN CONTENT */
        .main-content {
            padding: 30px;
        }

        /* Card Styles */
        .card-glass {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .card-glass:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.15);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        /* Animasi fade-in */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                margin-left: 0;
            }
            #content.active {
                margin-left: 280px;
            }
            .main-content {
                padding: 20px;
            }
            .date-time {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="wrapper">
        @include('components.sidebar')
        <div id="content">
            @include('components.navbar')
            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: rgba(40,167,69,0.9); border: none; border-radius: 12px;">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Sidebar toggle
        const sidebarCollapse = document.getElementById('sidebarCollapse');
        if (sidebarCollapse) {
            sidebarCollapse.addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('active');
                document.getElementById('content').classList.toggle('active');
            });
        }

        // Live clock update
        function updateDateTime() {
            const now = new Date();
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
            
            const dateElem = document.getElementById('currentDate');
            const timeElem = document.getElementById('currentTime');
            
            if (dateElem) dateElem.textContent = now.toLocaleDateString('id-ID', dateOptions);
            if (timeElem) timeElem.textContent = now.toLocaleTimeString('id-ID', timeOptions);
        }
        
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Add active class to current menu based on URL
        const currentUrl = window.location.pathname;
        const menuLinks = document.querySelectorAll('#sidebar ul li a');
        menuLinks.forEach(link => {
            if (link.getAttribute('href') === currentUrl) {
                link.closest('li').classList.add('active');
            }
        });
    </script>
</body>
</html>