<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>David Phal Magar | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for subtle enhancements */
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="#" class="font-bold text-xl tracking-tight text-indigo-950">DPM.</a>
                <div class="hidden md:flex space-x-8">
                    <a href="#about"
                        class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">About</a>
                    <a href="#skills"
                        class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Skills</a>
                    <a href="#projects"
                        class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Projects</a>
                    <a href="#contact"
                        class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex items-center min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-6">
                David Phal Magar
            </h1>
            <p class="text-lg md:text-xl text-indigo-600 font-semibold mb-4 uppercase tracking-wider">
                Full-Stack Web Developer | Laravel Developer | Software Engineer
            </p>
            <p class="mt-4 text-xl text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                I build scalable web applications, optimize systems, and transform ideas into working digital products.
                My focus is on practical problem-solving, performance, and clean architecture.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
                <a href="#projects"
                    class="inline-flex justify-center items-center px-8 py-3.5 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow-md transition-all">
                    View Projects
                </a>
                <a href="#contact"
                    class="inline-flex justify-center items-center px-8 py-3.5 border border-slate-300 text-base font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 shadow-sm hover:shadow-md transition-all">
                    Contact Me
                </a>
            </div>
            <p class="text-sm text-slate-500 font-medium tracking-wide">
                Laravel &bull; PHP &bull; MySQL &bull; Java &bull; C# &bull; Git &bull; REST APIs &bull; Web Performance
                Optimization
            </p>
        </div>
    </section>

    <section id="about" class="py-20 bg-white border-y border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 text-center">About Me</h2>
            <div class="space-y-6 text-lg text-slate-600 leading-relaxed">
                <p>
                    I am a software developer focused on building real, working systems rather than just prototypes. My
                    experience includes developing full-stack web applications using Laravel, designing databases,
                    optimizing website performance, and implementing authentication and role-based access control
                    systems.
                </p>
                <p>
                    I enjoy solving real-world technical problems such as improving application performance, designing
                    scalable database structures, and structuring maintainable codebases.
                </p>
                <p>
                    I am continuously improving my skills in system design, software architecture, and full-stack
                    development to build reliable and efficient applications.
                </p>
            </div>
        </div>
    </section>

    <section id="skills" class="py-20 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Technical Skills</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-semibold text-indigo-900 mb-4 flex items-center gap-2">Backend</h3>
                    <ul class="space-y-3 text-slate-600">
                        <li>PHP / Laravel</li>
                        <li>REST API Development</li>
                        <li>Auth & Authorization</li>
                        <li>MVC Architecture</li>
                    </ul>
                </div>

                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-semibold text-indigo-900 mb-4 flex items-center gap-2">Database</h3>
                    <ul class="space-y-3 text-slate-600">
                        <li>MySQL</li>
                        <li>Database Design</li>
                        <li>Query Optimization</li>
                        <li>Data Relationships & Constraints</li>
                    </ul>
                </div>

                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-semibold text-indigo-900 mb-4 flex items-center gap-2">Programming</h3>
                    <ul class="space-y-3 text-slate-600">
                        <li>Java (Swing GUI)</li>
                        <li>C#</li>
                        <li>C Programming</li>
                        <li>Python (Basic Automation)</li>
                    </ul>
                </div>

                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-semibold text-indigo-900 mb-4 flex items-center gap-2">Tools & Tech</h3>
                    <ul class="space-y-3 text-slate-600">
                        <li>Git & GitHub</li>
                        <li>Linux / cPanel Terminal</li>
                        <li>Hosting & Deployment</li>
                        <li>Debugging & Performance Optimization</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section id="projects" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Featured Projects</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <div
                    class="bg-slate-50 rounded-2xl p-8 border border-slate-100 group hover:bg-indigo-50/50 transition-colors">
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-700 transition-colors">
                        Business Website Platform</h3>
                    <p class="text-slate-600 mb-6">A multi-user business platform supporting different user roles such
                        as buyers, sellers, and businesses.</p>
                    <div class="mb-6">
                        <h4 class="font-semibold text-slate-900 mb-2">Features:</h4>
                        <ul class="list-disc list-inside text-slate-600 space-y-1">
                            <li>User authentication system</li>
                            <li>Role-based access control</li>
                            <li>Admin management system</li>
                            <li>Database-driven content</li>
                        </ul>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-auto">
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">Laravel</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">PHP</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">MySQL</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">Blade</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">Git</span>
                    </div>
                </div>

                <div
                    class="bg-slate-50 rounded-2xl p-8 border border-slate-100 group hover:bg-indigo-50/50 transition-colors">
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-700 transition-colors">
                        Admin Management System</h3>
                    <p class="text-slate-600 mb-6">Developed an admin system to manage users and platform data.</p>
                    <div class="mb-6">
                        <h4 class="font-semibold text-slate-900 mb-2">Features:</h4>
                        <ul class="list-disc list-inside text-slate-600 space-y-1">
                            <li>User CRUD operations</li>
                            <li>Role and permission management</li>
                            <li>Pagination and filtering</li>
                            <li>Clean UI using Blade templates</li>
                        </ul>
                    </div>
                </div>

                <div
                    class="bg-slate-50 rounded-2xl p-8 border border-slate-100 group hover:bg-indigo-50/50 transition-colors">
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-700 transition-colors">
                        User Progress Tracking System</h3>
                    <p class="text-slate-600 mb-6">Designed a database system to track user metrics such as weight and
                        calorie intake.</p>
                    <div class="mb-6">
                        <h4 class="font-semibold text-slate-900 mb-2">Features:</h4>
                        <ul class="list-disc list-inside text-slate-600 space-y-1">
                            <li>Unique user/date data storage</li>
                            <li>Data validation</li>
                            <li>Structured relational database</li>
                        </ul>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-auto">
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">MySQL</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">PHP</span>
                    </div>
                </div>

                <div
                    class="bg-slate-50 rounded-2xl p-8 border border-slate-100 group hover:bg-indigo-50/50 transition-colors">
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-700 transition-colors">
                        Desktop GUI Applications</h3>
                    <p class="text-slate-600 mb-6">Developed desktop applications using Java Swing and C# to understand
                        GUI design and object-oriented programming concepts.</p>
                    <div class="flex flex-wrap gap-2 mt-auto">
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">Java
                            Swing</span>
                        <span
                            class="px-3 py-1 bg-white text-xs font-medium text-slate-600 rounded-full border border-slate-200">C#</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-900 text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-3xl font-bold mb-8">What I Focus On</h2>
                    <ul class="space-y-4 text-slate-300 text-lg">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-indigo-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Writing clean, maintainable code
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-indigo-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Building real working systems
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-indigo-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Understanding how software works internally
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-indigo-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Improving system performance and architecture
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="text-3xl font-bold mb-8">Currently Learning</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="bg-slate-800 p-4 rounded-xl border border-slate-700 flex items-center justify-center text-center font-medium">
                            System Design</div>
                        <div
                            class="bg-slate-800 p-4 rounded-xl border border-slate-700 flex items-center justify-center text-center font-medium">
                            Software Architecture</div>
                        <div
                            class="bg-slate-800 p-4 rounded-xl border border-slate-700 flex items-center justify-center text-center font-medium">
                            Advanced Laravel</div>
                        <div
                            class="bg-slate-800 p-4 rounded-xl border border-slate-700 flex items-center justify-center text-center font-medium">
                            Backend Scalability</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="bg-white py-12 border-t border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-8">Let's Connect</h2>
            <div class="flex justify-center space-x-6 mb-8">
                <a href="mailto:your@email.com"
                    class="text-slate-500 hover:text-indigo-600 transition-colors text-lg font-medium">your@email.com</a>
                <span class="text-slate-300">|</span>
                <a href="https://github.com/yourusername"
                    class="text-slate-500 hover:text-indigo-600 transition-colors text-lg font-medium">GitHub</a>
                <span class="text-slate-300">|</span>
                <a href="https://linkedin.com/in/yourprofile"
                    class="text-slate-500 hover:text-indigo-600 transition-colors text-lg font-medium">LinkedIn</a>
            </div>
            <p class="text-slate-400 text-sm">&copy; 2026 David Phal Magar. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
