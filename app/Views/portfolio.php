<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Back-End Developer</title>
    
    <!-- Google Fonts: Outfit (Headings) & Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        amber: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            glow: 'rgba(245, 158, 11, 0.5)',
                        },
                        dark: {
                            bg: '#0a0a0a',
                            card: '#121212',
                            border: '#1f1f1f'
                        }
                    },
                    boxShadow: {
                        'glow': '0 0 20px -5px rgba(245, 158, 11, 0.3)',
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0a0a; 
        }
        ::-webkit-scrollbar-thumb {
            background: #333; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #f59e0b; 
        }
        
        .glass-nav {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-dark-bg text-slate-200 font-sans antialiased selection:bg-amber-500/30 selection:text-amber-400">

    <!-- Navbar -->
    <nav class="glass-nav fixed w-full z-50 transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="font-heading text-2xl font-bold tracking-tight text-white hover:text-amber-500 transition-colors duration-300">
                CE.<span class="text-amber-500">Student</span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 text-sm font-medium items-center">
                <a href="#about" class="text-slate-400 hover:text-amber-400 transition-all duration-300 hover:-translate-y-0.5">About</a>
                <a href="#projects" class="text-slate-400 hover:text-amber-400 transition-all duration-300 hover:-translate-y-0.5">Projects</a>
                <a href="#skills" class="text-slate-400 hover:text-amber-400 transition-all duration-300 hover:-translate-y-0.5">Skills</a>
                <a href="mailto:mahsanulfurqon8@gmail.com" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 text-black font-bold text-xs tracking-wide shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 hover:scale-105 transition-all duration-300">
                    CONTACT ME
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-2xl text-slate-300 hover:text-amber-500 transition focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu using standard Tailwind classes (no external JS dependency) -->
        <div id="mobile-menu" class="hidden md:hidden absolute w-full bg-dark-card border-b border-dark-border shadow-2xl">
            <div class="flex flex-col px-6 py-4 space-y-4 text-center">
                <a href="#about" class="text-slate-400 hover:text-amber-400 transition block py-2 border-b border-white/5">About</a>
                <a href="#projects" class="text-slate-400 hover:text-amber-400 transition block py-2 border-b border-white/5">Projects</a>
                <a href="#skills" class="text-slate-400 hover:text-amber-400 transition block py-2 border-b border-white/5">Skills</a>
                <a href="mailto:mahsanulfurqon8@gmail.com" class="text-amber-500 font-bold block py-2">Contact Me</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="home" class="min-h-screen flex items-center relative pt-20 overflow-hidden">
        <!-- Background Glow -->
        <div class="absolute top-20 right-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl -z-10 animate-pulse"></div>
        <div class="absolute bottom-20 left-0 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl -z-10"></div>

        <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right" data-aos-duration="1000">
                <div class="inline-block px-3 py-1 mb-6 text-xs font-semibold tracking-wider text-amber-500 uppercase bg-amber-500/10 rounded-full border border-amber-500/20">
                    Welcome to my portfolio
                </div>
                <h2 class="font-heading text-5xl md:text-7xl font-extrabold mb-6 leading-tight text-white">
                    Hi, I'm a <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-500 to-amber-600 drop-shadow-sm">Back-End Dev</span>
                </h2>
                <p class="text-slate-400 text-lg md:text-xl mb-8 max-w-lg leading-relaxed border-l-4 border-amber-500/50 pl-4">
                    6th Semester Computer Engineering student at <span class="text-slate-200">Brawijaya University</span>. Currently building scalable systems at <span class="text-amber-400 font-medium">BPOM Surabaya</span>.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="https://github.com/Flax9" target="_blank" class="w-12 h-12 flex items-center justify-center rounded-full bg-dark-card border border-dark-border text-slate-400 hover:text-white hover:bg-amber-600 hover:border-amber-600 transition-all duration-300 hover:scale-110 shadow-lg group">
                        <i class="fab fa-github text-xl group-hover:animate-bounce"></i>
                    </a>
                    <a href="https://linkedin.com/in/ahsanul-furqon" target="_blank" class="w-12 h-12 flex items-center justify-center rounded-full bg-dark-card border border-dark-border text-slate-400 hover:text-white hover:bg-[#0077b5] hover:border-[#0077b5] transition-all duration-300 hover:scale-110 shadow-lg group">
                        <i class="fab fa-linkedin text-xl group-hover:animate-bounce"></i>
                    </a>
                    <span class="ml-4 px-4 py-2 rounded-lg bg-dark-card border border-amber-500/20 text-xs text-amber-500 font-bold shadow-glow">
                        GPA: 3.61
                    </span>
                </div>
            </div>
            
            <!-- Personal Photo -->
            <div data-aos="fade-left" data-aos-duration="1000" class="relative hidden md:flex justify-center group">
                <!-- Background Blob/Glow -->
                <div class="absolute -inset-1 bg-gradient-to-tr from-amber-500 to-amber-700 opacity-20 blur-2xl rounded-full group-hover:opacity-40 transition duration-1000"></div>
                
                <!-- Image Container -->
                <div class="relative w-80 h-80 md:w-96 md:h-96 rounded-full p-2 border-2 border-amber-500/20 bg-dark-card shadow-2xl overflow-hidden group-hover:border-amber-500/50 transition-all duration-500">
                    <img src="assets/img/pp1.jpg" alt="Profile Photo" class="w-full h-full object-cover rounded-full filter grayscale hover:grayscale-0 transition-all duration-500 transform group-hover:scale-105">
                </div>

                <!-- Floating Badge -->
                <div class="absolute bottom-10 -right-4 bg-dark-card border border-amber-500/30 px-4 py-2 rounded-xl shadow-lg animate-bounce hidden lg:block">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                        <span class="text-xs font-bold text-slate-300">Open to Work</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-slate-500">
            <i class="fas fa-chevron-down text-xl"></i>
        </div>
    </header>

    <!-- Identity / About Section (Compact Timeline) -->
    <section id="about" class="py-16 scroll-mt-16 bg-dark-bg relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-12" data-aos="fade-up">
                <h3 class="font-heading text-3xl md:text-4xl font-bold mb-2 text-white">My <span class="text-amber-500">Journey</span></h3>
                <p class="text-slate-400 text-sm max-w-xl mx-auto">Tracing the path from academic foundations to professional expertise.</p>
            </div>

            <!-- Timeline Container -->
            <div class="relative max-w-5xl mx-auto">
                <!-- Vertical Line (Desktop: Center [50%], Mobile: Left [8px]) -->
                <div class="absolute left-8 md:left-1/2 h-full w-0.5 bg-gradient-to-b from-amber-500 via-purple-500 to-blue-500 transform md:-translate-x-1/2"></div>

                <!-- Item 1: Education (Left on Desktop) -->
                <div class="relative flex items-center justify-between md:justify-normal mb-8 w-full">
                    <div class="order-1 md:w-1/2 text-left md:text-right pl-20 md:pl-0 pr-0 md:pr-12" data-aos="fade-right">
                        <div class="p-5 bg-dark-card border border-dark-border rounded-xl shadow-lg hover:border-amber-500/50 transition-all duration-300 group relative">
                             <!-- Arrow -->
                            <div class="hidden md:block absolute top-1/2 -right-2 w-3 h-3 bg-dark-card border-t border-r border-dark-border transform rotate-45 -translate-y-1/2 group-hover:border-amber-500/50 transition-colors"></div>
                            
                            <h4 class="font-heading text-lg font-bold text-white mb-1">Brawijaya University</h4>
                            <p class="text-amber-500 text-xs font-bold mb-2 uppercase tracking-wider">2023 - Present</p>
                            <p class="text-slate-400 text-xs leading-relaxed">
                                Computer Engineering Student (6th Semester). Maintaining a <span class="text-white font-bold">GPA of 3.61</span> while active in laboratory assistant roles.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Dot -->
                    <div class="z-20 flex items-center order-1 bg-dark-bg shadow-xl w-6 h-6 rounded-full absolute left-4 md:left-1/2 transform -translate-x-1/2 border-2 border-amber-500">
                        <div class="w-2 h-2 bg-amber-500 rounded-full mx-auto animate-pulse"></div>
                    </div>

                     <!-- Empty Space for Balancer -->
                    <div class="order-1 md:w-1/2 hidden md:block"></div>
                </div>

                <!-- Item 2: Experience (Right on Desktop) -->
                <div class="relative flex items-center justify-between md:justify-normal mb-8 w-full">
                    <!-- Empty Space for Balancer -->
                    <div class="order-1 md:w-1/2 hidden md:block"></div>

                    <!-- Dot -->
                    <div class="z-20 flex items-center order-1 bg-dark-bg shadow-xl w-6 h-6 rounded-full absolute left-4 md:left-1/2 transform -translate-x-1/2 border-2 border-blue-500">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mx-auto animate-pulse"></div>
                    </div>

                    <div class="order-1 md:w-1/2 text-left pl-20 md:pl-12" data-aos="fade-left">
                         <div class="p-5 bg-dark-card border border-dark-border rounded-xl shadow-lg hover:border-blue-500/50 transition-all duration-300 group relative">
                            <!-- Arrow -->
                            <div class="hidden md:block absolute top-1/2 -left-2 w-3 h-3 bg-dark-card border-b border-l border-dark-border transform rotate-45 -translate-y-1/2 group-hover:border-blue-500/50 transition-colors"></div>

                            <h4 class="font-heading text-lg font-bold text-white mb-1">System Developer Intern</h4>
                            <p class="text-blue-500 text-xs font-bold mb-2 uppercase tracking-wider">2025 (BPOM Surabaya)</p>
                            <p class="text-slate-400 text-xs leading-relaxed">
                                Developed innovative internal web applications for automated data entry and reporting using <span class="text-white font-bold">CodeIgniter 4</span>.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Item 3: Current Focus (Left on Desktop) -->
                <div class="relative flex items-center justify-between md:justify-normal w-full">
                    <div class="order-1 md:w-1/2 text-left md:text-right pl-20 md:pl-0 pr-0 md:pr-12" data-aos="fade-right">
                        <div class="p-5 bg-dark-card border border-dark-border rounded-xl shadow-lg hover:border-purple-500/50 transition-all duration-300 group relative">
                             <!-- Arrow -->
                            <div class="hidden md:block absolute top-1/2 -right-2 w-3 h-3 bg-dark-card border-t border-r border-dark-border transform rotate-45 -translate-y-1/2 group-hover:border-purple-500/50 transition-colors"></div>

                            <h4 class="font-heading text-lg font-bold text-white mb-1">Tech Specialization</h4>
                            <p class="text-purple-500 text-xs font-bold mb-2 uppercase tracking-wider">Current Focus</p>
                            <p class="text-slate-400 text-xs leading-relaxed">
                                Deepening expertise in <span class="text-white font-bold">Backend Architecture</span>, RESTful APIs, and building scalable <span class="text-white font-bold">Data Pipelines (ETL)</span>.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Dot -->
                    <div class="z-20 flex items-center order-1 bg-dark-bg shadow-xl w-6 h-6 rounded-full absolute left-4 md:left-1/2 transform -translate-x-1/2 border-2 border-purple-500">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mx-auto animate-pulse"></div>
                    </div>

                     <!-- Empty Space for Balancer -->
                    <div class="order-1 md:w-1/2 hidden md:block"></div>
                </div>

            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="bg-[#0f0f0f] py-24 relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="font-heading text-3xl md:text-4xl font-bold mb-4 text-white">Featured <span class="text-amber-500">Projects</span></h3>
                <p class="text-slate-400 max-w-2xl mx-auto">Some of the technical challenges I've tackled, from data analysis automation to ETL pipelines.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                
                <!-- Project Card 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="group relative bg-dark-card rounded-2xl border border-dark-border p-8 hover:border-amber-500/50 transition-all duration-300 hover:shadow-glow hover:-translate-y-2">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-100 transition duration-500">
                        <i class="fas fa-arrow-up-right-from-square text-2xl text-amber-500"></i>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-amber-500/10 flex items-center justify-center mb-6 group-hover:bg-amber-500 transition-colors duration-300">
                        <i class="fas fa-flask text-2xl text-amber-500 group-hover:text-black transition-colors duration-300"></i>
                    </div>
                    <h4 class="font-heading text-xl font-bold mb-3 text-white">Web Data Analysis System (Internship)</h4>
                    <p class="text-slate-400 mb-6 text-sm leading-relaxed border-l-2 border-slate-700 pl-4 group-hover:border-amber-500 transition-colors">
                        Developed internal web applications using <span class="text-white font-bold">PHP (CodeIgniter 4)</span> at BPOM Surabaya for automated data entry and reporting.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-amber-500 uppercase tracking-wide border border-slate-700">CodeIgniter 4</span>
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-slate-300 uppercase tracking-wide border border-slate-700">MySQL</span>
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-slate-300 uppercase tracking-wide border border-slate-700">Backend</span>
                    </div>
                </div>

                <!-- Project Card 2 -->
                <div data-aos="fade-up" data-aos-delay="200" class="group relative bg-dark-card rounded-2xl border border-dark-border p-8 hover:border-amber-500/50 transition-all duration-300 hover:shadow-glow hover:-translate-y-2">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-100 transition duration-500">
                        <i class="fas fa-arrow-up-right-from-square text-2xl text-amber-500"></i>
                    </div>
                    <div class="w-14 h-14 rounded-xl bg-blue-500/10 flex items-center justify-center mb-6 group-hover:bg-blue-500 transition-colors duration-300">
                        <i class="fas fa-database text-2xl text-blue-500 group-hover:text-black transition-colors duration-300"></i>
                    </div>
                    <h4 class="font-heading text-xl font-bold mb-3 text-white">Automated ETL Pipeline</h4>
                    <p class="text-slate-400 mb-6 text-sm leading-relaxed border-l-2 border-slate-700 pl-4 group-hover:border-blue-500 transition-colors">
                        Implemented <span class="text-white font-bold">ETL Pipelines</span> using <span class="text-white font-bold">Apache Airflow</span> and <span class="text-white font-bold">Docker</span> to automate data integration for academic projects.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-blue-400 uppercase tracking-wide border border-slate-700">Airflow</span>
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-slate-300 uppercase tracking-wide border border-slate-700">Docker</span>
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-[10px] font-bold text-slate-300 uppercase tracking-wide border border-slate-700">Python</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-24 bg-dark-bg relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 w-full h-full bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-amber-900/10 via-dark-bg to-dark-bg -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="font-heading text-3xl md:text-4xl font-bold mb-4 text-white">Technical <span class="text-amber-500">Stack</span></h3>
                <p class="text-slate-400">The tools and technologies I use to build robust software.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Skill 1 -->
                <div data-aos="zoom-in" data-aos-delay="100" class="bg-dark-card p-6 rounded-xl border border-dark-border hover:border-amber-500/30 hover:bg-slate-900/50 transition-all duration-300 group text-center">
                    <div class="inline-flex p-3 rounded-full bg-purple-500/10 mb-4 group-hover:bg-purple-500 transition-colors duration-300">
                        <i class="fab fa-php text-3xl text-purple-400 group-hover:text-white transition-colors"></i>
                    </div>
                    <p class="font-bold text-white mb-1">Languages</p>
                    <p class="text-xs text-slate-500">PHP (CI4), Python, C++</p>
                </div>
                
                <!-- Skill 2 -->
                <div data-aos="zoom-in" data-aos-delay="200" class="bg-dark-card p-6 rounded-xl border border-dark-border hover:border-amber-500/30 hover:bg-slate-900/50 transition-all duration-300 group text-center">
                    <div class="inline-flex p-3 rounded-full bg-blue-500/10 mb-4 group-hover:bg-blue-500 transition-colors duration-300">
                        <i class="fas fa-server text-3xl text-blue-400 group-hover:text-white transition-colors"></i>
                    </div>
                    <p class="font-bold text-white mb-1">Databases</p>
                    <p class="text-xs text-slate-500">MySQL, PostgreSQL</p>
                </div>
                
                <!-- Skill 3 -->
                <div data-aos="zoom-in" data-aos-delay="300" class="bg-dark-card p-6 rounded-xl border border-dark-border hover:border-amber-500/30 hover:bg-slate-900/50 transition-all duration-300 group text-center">
                    <div class="inline-flex p-3 rounded-full bg-cyan-500/10 mb-4 group-hover:bg-cyan-500 transition-colors duration-300">
                        <i class="fab fa-docker text-3xl text-cyan-400 group-hover:text-white transition-colors"></i>
                    </div>
                    <p class="font-bold text-white mb-1">DevOps</p>
                    <p class="text-xs text-slate-500">Docker, Apache Airflow</p>
                </div>
                
                <!-- Skill 4 -->
                <div data-aos="zoom-in" data-aos-delay="400" class="bg-dark-card p-6 rounded-xl border border-dark-border hover:border-amber-500/30 hover:bg-slate-900/50 transition-all duration-300 group text-center">
                    <div class="inline-flex p-3 rounded-full bg-orange-500/10 mb-4 group-hover:bg-orange-500 transition-colors duration-300">
                        <i class="fas fa-network-wired text-3xl text-orange-400 group-hover:text-white transition-colors"></i>
                    </div>
                    <p class="font-bold text-white mb-1">System</p>
                    <p class="text-xs text-slate-500">OSPF & Git/GitHub</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-black py-12 border-t border-dark-border">
        <div class="container mx-auto px-6 text-center" data-aos="fade-in">
            <h2 class="font-heading text-2xl font-bold text-white mb-6">Let's Build Something <span class="text-amber-500">Amazing</span></h2>
            <div class="flex justify-center space-x-6 mb-8">
                <a href="#" class="text-slate-400 hover:text-white transition"><i class="fab fa-twitter text-xl"></i></a>
                <a href="https://github.com/Flax9" target="_blank" class="text-slate-400 hover:text-white transition"><i class="fab fa-github text-xl"></i></a>
                <a href="https://linkedin.com/in/ahsanul-furqon" target="_blank" class="text-slate-400 hover:text-white transition"><i class="fab fa-linkedin text-xl"></i></a>
                <a href="#" class="text-slate-400 hover:text-white transition"><i class="fas fa-envelope text-xl"></i></a>
            </div>
            <p class="text-slate-600 text-sm">
                &copy; 2026 Muhammad Ahsanul Furqon. <br>
                Crafted with <span class="text-amber-500">CodeIgniter 4</span> & <span class="text-amber-500">Amber Glow</span>.
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });

        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        // Close menu when clicking a link
        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
