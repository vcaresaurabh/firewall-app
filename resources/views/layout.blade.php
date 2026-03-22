<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firewall Security - Network Scanning Interface</title>
    <script>
        // Global animation utilities - defined early to ensure availability
        window.animateValue = function(element, start, end, duration, callback) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                element.textContent = value.toLocaleString();
                if (callback) callback(progress);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        };

        // Smooth page transition
        window.navigateTo = function(url) {
            const content = document.getElementById('app');
            content.classList.add('page-exit-active');
            setTimeout(() => {
                window.location.href = url;
            }, 300);
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            font-family: 'Lato', sans-serif;
        }

        body {
            background: #FFFFFF;
            color: #1F2937;
            overflow: hidden;
        }

        body.dark {
            background-color: #FFFFFF;
        }

        /* Smooth page transitions */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(10px);
            }
        }

        .page-enter-active {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-exit-active {
            animation: fadeOut 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        /* Hide scrollbars globally */
        ::-webkit-scrollbar {
            display: none;
        }
        
        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .shimmer {
            animation: shimmer 2s infinite;
            background: linear-gradient(90deg, #F3F4F6 25%, #E5E7EB 50%, #F3F4F6 75%);
            background-size: 200% 100%;
        }
    </style>
</head>
<body class="dark">
    <div id="app" class="w-full h-full">
        @yield('content')
    </div>
</body>
</html>
