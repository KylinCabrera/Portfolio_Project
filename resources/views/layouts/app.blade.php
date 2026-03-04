<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kylin Cabrera | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>

<body class="bg-gradient-to-br from-[#f5f5f4] via-[#fafaf9] to-[#fce7d3] 
             dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 
             text-gray-800 dark:text-gray-100 
             font-sans scroll-smooth min-h-screen transition-colors duration-500">
</head>

<body class="bg-gradient-to-br from-[#f5f5f4] via-[#fafaf9] to-[#fce7d3] text-gray-800 font-sans scroll-smooth min-h-screen">
<nav class="fixed w-full bg-white/80 dark:bg-slate-900/80 backdrop-blur-md z-50 border-b dark:border-slate-800">
    <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
        <span class="font-bold text-lg tracking-tighter dark:text-white">KYLIN.DEV</span>
        
        <div class="flex items-center gap-2 sm:gap-6">
            <div class="flex space-x-2 sm:space-x-6 text-[10px] sm:text-sm font-medium dark:text-gray-300">
                <a href="#about" class="hover:text-blue-600 transition">About</a>
                <a href="#education" class="hover:text-blue-600 transition">Education</a>
                <a href="#projects" class="hover:text-blue-600 transition">Projects</a>
                <a href="#skills" class="hover:text-blue-600 transition">Skills</a>
                <a href="#contact" class="hover:text-blue-600 transition">Contact</a>
            </div>

            <button id="theme-toggle" class="p-1.5 rounded-lg bg-gray-100 dark:bg-slate-800 border dark:border-slate-700">
                <span id="theme-toggle-icon" class="text-xs">🌙</span>
            </button>
        </div>
    </div>
</nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-10 text-center text-gray-500 border-t">
        <p>&copy; {{ date('Y') }} Kylin Cabrera. Built with Laravel.</p>
    </footer>

    <script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-toggle-icon');
    const html = document.documentElement;

    // Check for saved theme
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
        themeIcon.innerText = '☀️';
    }

    themeToggleBtn.addEventListener('click', () => {
        html.classList.toggle('dark');
        
        if (html.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
            themeIcon.innerText = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            themeIcon.innerText = '🌙';
        }
    });
</script>

</body>
</html>