<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- PWA  -->
    <link rel="manifest" href="{{ url('/manifest.json') }}">
    <script>
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/service-worker.js')
          .then(function(reg) {
            // console.log('Service worker registered:', reg);
          })
          .catch(function(err) {
            console.log('Service worker registration failed:', err);
          });
      }
    </script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff2d20;
            --primary-hover: #e62a1e;
            --text-primary: #1a1a1a;
            --text-secondary: #4a5568;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --border-color: #e2e8f0;
            --radius: 8px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .dark-mode {
            --text-primary: #edf2f7;
            --text-secondary: #cbd5e0;
            --bg-primary: #1a202c;
            --bg-secondary: #2d3748;
            --border-color: #4a5568;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            line-height: 1.6;
            transition: background-color 0.3s ease;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-primary);
            text-decoration: none;
        }
        
        .logo svg {
            height: 2rem;
            margin-right: 0.75rem;
        }
        
        .nav {
            display: flex;
            gap: 1.5rem;
        }
        
        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }
        
        .btn:hover {
            background-color: var(--primary-hover);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }
        
        .btn-outline:hover {
            background-color: var(--bg-primary);
        }
        
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-secondary);
            max-width: 700px;
            margin-bottom: 2.5rem;
        }
        
        .hero-actions {
            display: flex;
            gap: 1rem;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .feature {
            background-color: var(--bg-primary);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: var(--shadow);
        }
        
        .feature-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            background-color: rgba(255, 45, 32, 0.1);
            color: var(--primary-color);
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: var(--text-secondary);
        }
        
        .footer {
            text-align: center;
            padding: 2rem 0;
            color: var(--text-secondary);
            border-top: 1px solid var(--border-color);
            margin-top: 4rem;
        }
        
        .theme-toggle {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.25rem;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.25rem;
            }
            
            .hero-subtitle {
                font-size: 1.125rem;
            }
            
            .hero-actions {
                flex-direction: column;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav {
                margin-top: 1rem;
            }
        }
        .form-card {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        
        .form-card:hover {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .form-section {
            border-left: 4px solid #4f46e5;
            transition: all 0.3s ease;
        }
        
        .form-section:hover {
            border-left-color: #7c3aed;
        }
        
        .color-preview {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: inline-block;
            margin-left: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .icon-preview {
            transition: all 0.3s ease;
        }
        
        .icon-preview:hover {
            transform: scale(1.1);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transition: all 0.3s ease;
        }
        
        .btn-save:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            transform: translateY(-2px);
        }
        
        .success-message {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="#" class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" fill="currentColor">
                    <path d="M41.62,16.57H32.73L25,5.5L17.27,16.57H8.38L25,42.5L41.62,16.57z M25,12.29l3.44,5.28h-6.88L25,12.29z M17.1,18.57 l-5.23,8h4.07L25,10.96l8.78,13.46h-4.07L32.9,18.57H17.1z"/>
                </svg>
                {{ config('app.name', 'Laravel') }}
            </a>
            
            <nav class="nav">
                <button id="installPWA" 
                        style="display:none; padding: 10px 20px; color: #000; border: none; border-radius: 8px; cursor: pointer; z-index: 999;">
                📲 Install App
                </button>
        
                <button class="theme-toggle" id="themeToggle">🌙</button>
            </nav>
        </header>

        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">PWA Settings</h1>
                <p class="text-lg text-gray-600">Configure your Progressive Web Application</p>
            </div>
            
            <!-- Success Message (hidden by default) -->
            <div class="success-message bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md hidden">
                <p class="font-medium"><i class="fas fa-check-circle mr-2"></i> Your PWA settings have been updated successfully!</p>
            </div>
            
            <!-- Form Card -->
            <div class="bg-white form-card p-6 md:p-8">
                <form id="pwaForm" action="/admin/pwa" method="POST" enctype="multipart/form-data">
                    <!-- CSRF Token Simulation (since you're not using Laravel's CSRF) -->
                    <input type="hidden" name="_token" value="simulated-csrf-token-for-demo">
                    
                    <!-- App Info Section -->
                    <div class="form-section pl-4 mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-mobile-alt mr-2 text-indigo-600"></i>
                            Application Information
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- App Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">App Name</label>
                                <input type="text" name="app_name" value="My PWA App" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            </div>
                            
                            <!-- Short Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Short Name</label>
                                <input type="text" name="short_name" value="MyPWA" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            </div>
                        </div>
                        
                        <!-- Start URL -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start URL</label>
                            <input type="text" name="start_url" value="/" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        </div>
                    </div>
                    
                    <!-- Display Settings Section -->
                    <div class="form-section pl-4 mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-desktop mr-2 text-indigo-600"></i>
                            Display Settings
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Display Mode -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Display Mode</label>
                                <select name="display" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="standalone" selected>Standalone</option>
                                    <option value="fullscreen">Fullscreen</option>
                                    <option value="minimal-ui">Minimal UI</option>
                                    <option value="browser">Browser</option>
                                </select>
                            </div>
                            
                            <!-- Orientation -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Orientation</label>
                                <select name="orientation" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                    <option value="any" selected>Any</option>
                                    <option value="portrait">Portrait</option>
                                    <option value="landscape">Landscape</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Color Settings -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <!-- Background Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Background Color
                                    <span class="color-preview" id="bgColorPreview" style="background-color: #ffffff"></span>
                                </label>
                                <input type="color" name="background_color" value="#ffffff" 
                                       class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer">
                            </div>
                            
                            <!-- Theme Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Theme Color
                                    <span class="color-preview" id="themeColorPreview" style="background-color: #4f46e5"></span>
                                </label>
                                <input type="color" name="theme_color" value="#4f46e5" 
                                       class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Icons Section -->
                    <div class="form-section pl-4 mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-icons mr-2 text-indigo-600"></i>
                            Application Icons
                        </h2>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Icons (Multiple Sizes)</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-500 transition" id="fileUploadLabel">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-sm text-gray-500">Click to upload or drag and drop</p>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                    </div>
                                    <input type="file" name="icons[]" multiple class="hidden" id="fileInput">
                                </label>
                            </div>
                        </div>
                        
                        <!-- Icon Preview -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Icons</label>
                            <div class="flex flex-wrap gap-4">
                                <div class="icon-preview bg-gray-100 p-3 rounded-lg text-center">
                                    <img src="https://via.placeholder.com/72/4f46e5/ffffff?text=72x72" alt="72x72" class="mx-auto mb-1 rounded">
                                    <span class="text-xs text-gray-600">72x72</span>
                                </div>
                                <div class="icon-preview bg-gray-100 p-3 rounded-lg text-center">
                                    <img src="https://via.placeholder.com/96/4f46e5/ffffff?text=96x96" alt="96x96" class="mx-auto mb-1 rounded">
                                    <span class="text-xs text-gray-600">96x96</span>
                                </div>
                                <div class="icon-preview bg-gray-100 p-3 rounded-lg text-center">
                                    <img src="https://via.placeholder.com/128/4f46e5/ffffff?text=128x128" alt="128x128" class="mx-auto mb-1 rounded">
                                    <span class="text-xs text-gray-600">128x128</span>
                                </div>
                                <div class="icon-preview bg-gray-100 p-3 rounded-lg text-center">
                                    <img src="https://via.placeholder.com/144/4f46e5/ffffff?text=144x144" alt="144x144" class="mx-auto mb-1 rounded">
                                    <span class="text-xs text-gray-600">144x144</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 pt-4">
                        <button type="reset" class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                            Reset
                        </button>
                        <button type="submit" class="btn-save px-5 py-2.5 text-white font-medium rounded-lg shadow-md">
                            <i class="fas fa-save mr-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Solutions Section -->
            <div class="mt-8 solution-box rounded-2xl p-6 shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-blue-600"></i>
                    Solutions for 403 Error Without Authentication
                </h3>
                
                <div class="space-y-4">
                    <div class="p-4 bg-white rounded-lg">
                        <h4 class="font-medium text-blue-800 mb-2">1. Check Your Routes</h4>
                        <p class="text-sm text-gray-700">Make sure you have both GET and POST routes defined:</p>
                        <pre class="bg-gray-100 p-2 mt-2 rounded text-xs">
    // routes/web.php
    Route::get('/admin/pwa', [SettingController::class, 'edit'])->name('pwa.edit');
    Route::post('/admin/pwa', [SettingController::class, 'update'])->name('pwa.update');</pre>
                    </div>
                    
                    <div class="p-4 bg-white rounded-lg">
                        <h4 class="font-medium text-blue-800 mb-2">2. Verify CSRF Token</h4>
                        <p class="text-sm text-gray-700">Since you're not using authentication, make sure your form includes the CSRF token:</p>
                        <pre class="bg-gray-100 p-2 mt-2 rounded text-xs">
    &lt;form action="{{ route('pwa.update') }}" method="POST" enctype="multipart/form-data"&gt;
        @csrf
        &lt;!-- form fields --&gt;
    &lt;/form&gt;</pre>
                    </div>
                    
                    <div class="p-4 bg-white rounded-lg">
                        <h4 class="font-medium text-blue-800 mb-2">3. Temporary CSRF Exception (For Development)</h4>
                        <p class="text-sm text-gray-700">If needed, you can temporarily disable CSRF protection for this route:</p>
                        <pre class="bg-gray-100 p-2 mt-2 rounded text-xs">
    // app/Http/Middleware/VerifyCsrfToken.php
    protected $except = [
        'admin/pwa'
    ];</pre>
                        <p class="text-xs text-red-600 mt-1">Note: Only do this during development, not in production.</p>
                    </div>
                    
                    <div class="p-4 bg-white rounded-lg">
                        <h4 class="font-medium text-blue-800 mb-2">4. Check File Upload Configuration</h4>
                        <p class="text-sm text-gray-700">Make sure your PHP configuration allows file uploads:</p>
                        <pre class="bg-gray-100 p-2 mt-2 rounded text-xs">
    // Check php.ini settings
    file_uploads = On
    upload_max_filesize = 10M
    post_max_size = 10M</pre>
                    </div>
                </div>
            </div>
        </div>


        <footer class="footer">
            <p>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
        </footer>
    </div>

    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        
        // Check for saved theme preference or respect OS preference
        if (localStorage.getItem('theme') === 'dark' || 
            (window.matchMedia('(prefers-color-scheme: dark)').matches && !localStorage.getItem('theme'))) {
            body.classList.add('dark-mode');
            themeToggle.textContent = '☀️';
        }
        
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                themeToggle.textContent = '☀️';
            } else {
                localStorage.setItem('theme', 'light');
                themeToggle.textContent = '🌙';
            }
        });
    </script>

    {{-- <script src="{{ asset('/sw.js') }}"></script>
    <script>
    if ("serviceWorker" in navigator) {
        // Register a service worker hosted at the root of the
        // site using the default scope.
        navigator.serviceWorker.register("/sw.js").then(
        (registration) => {
            console.log("Service worker registration succeeded:", registration);
        },
        (error) => {
            console.error(`Service worker registration failed: ${error}`);
        },
        );
    } else {
        console.error("Service workers are not supported.");
    }
    </script> --}}
    {{-- for custom btn  --}}
    <script>
        let deferredPrompt;
        const installBtn = document.getElementById('installPWA');
      
        window.addEventListener('beforeinstallprompt', (e) => {
          // Prevent the default mini-infobar
          e.preventDefault();
          deferredPrompt = e;
      
          // Show your custom install button
          installBtn.style.display = 'block';
        });
      
        installBtn.addEventListener('click', async () => {
          installBtn.style.display = 'none';
          if (deferredPrompt) {
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            console.log(`User response to install: ${outcome}`);
            deferredPrompt = null;
          }
        });
      </script>
      
      {{-- for color  --}}
      <script>
        // Update color preview when color inputs change
        document.querySelectorAll('input[type="color"]').forEach(input => {
            input.addEventListener('input', function() {
                const preview = this.previousElementSibling.querySelector('.color-preview');
                if (preview) {
                    preview.style.backgroundColor = this.value;
                }
            });
        });
        
        // File upload styling
        const fileInput = document.querySelector('input[type="file"]');
        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const label = this.closest('label');
                    label.classList.add('border-indigo-500');
                    label.querySelector('.fa-cloud-upload-alt').classList.add('text-indigo-600');
                }
            });
        }


            // Form submission handling
            document.getElementById('pwaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simulate successful form submission
            document.querySelector('.success-message').classList.remove('hidden');
            
            // Scroll to success message
            document.querySelector('.success-message').scrollIntoView({ 
                behavior: 'smooth',
                block: 'center'
            });
            
            // Hide success message after 5 seconds
            setTimeout(() => {
                document.querySelector('.success-message').classList.add('hidden');
            }, 5000);
        });
    </script>
      <script src="{{ asset('pwa-install.js') }}"></script>
    
    
    
    </body>
</html>