<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'بدّل') }} - @yield('title', 'منصة تبادل السلع')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts - Cairo للعربية -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    
    <!-- Navigation Bar -->
    <nav class="gradient-bg shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 space-x-reverse">
                    <div class="bg-white rounded-full p-2">
                        <i class="fas fa-exchange-alt text-purple-600 text-2xl"></i>
                    </div>
                    <span class="text-white text-2xl font-bold">بدّل</span>
                </a>
                
                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-6 space-x-reverse">
                    <a href="{{ route('home') }}" class="text-white hover:text-purple-200 transition font-semibold">
                        <i class="fas fa-home ml-2"></i>الرئيسية
                    </a>
                    <a href="{{ route('items.index') }}" class="text-white hover:text-purple-200 transition font-semibold">
                        <i class="fas fa-box ml-2"></i>السلع
                    </a>
                    @auth
                        <a href="{{ route('swaps.index') }}" class="text-white hover:text-purple-200 transition font-semibold">
                            <i class="fas fa-exchange-alt ml-2"></i>طلبات التبديل
                        </a>
                    @endauth
                </div>
                
                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-3 space-x-reverse">
                    @guest
                        <a href="{{ route('login') }}" class="bg-white text-purple-600 px-6 py-2 rounded-full font-bold hover:bg-purple-100 transition">
                            تسجيل الدخول
                        </a>
                        <a href="{{ route('register') }}" class="bg-purple-800 text-white px-6 py-2 rounded-full font-bold hover:bg-purple-900 transition">
                            إنشاء حساب
                        </a>
                    @else
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 bg-white bg-opacity-20 px-4 py-2 rounded-full hover:bg-opacity-30 transition">
                                <div class="bg-white w-8 h-8 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-purple-600"></i>
                                </div>
                                <span class="text-white font-bold">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-white text-sm"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50" style="display: none;">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                                    <i class="fas fa-tachometer-alt ml-2 text-purple-600"></i>
                                    لوحة التحكم
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                                    <i class="fas fa-user-edit ml-2 text-purple-600"></i>
                                    الملف الشخصي
                                </a>
                                <a href="{{ route('items.create') }}" class="block px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                                    <i class="fas fa-plus-circle ml-2 text-purple-600"></i>
                                    إضافة سلعة
                                </a>
                                <a href="{{ route('swaps.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                                    <i class="fas fa-exchange-alt ml-2 text-purple-600"></i>
                                    طلبات التبديل
                                </a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-right px-4 py-3 text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-sign-out-alt ml-2"></i>
                                        تسجيل الخروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-exchange-alt ml-2 text-purple-400"></i>
                        بدّل
                    </h3>
                    <p class="text-gray-400 leading-relaxed">
                        منصة عربية مبتكرة لتبادل السلع بين المستخدمين بسهولة وأمان تام.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-4">روابط سريعة</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">الرئيسية</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">السلع المتاحة</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">كيف يعمل</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">الأسئلة الشائعة</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div>
                    <h4 class="text-lg font-bold mb-4">الفئات</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">إلكترونيات</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">أثاث</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">ملابس</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition">كتب</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-bold mb-4">تواصل معنا</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-envelope ml-2 text-purple-400"></i>
                            alkordia51@gmail.com
                        </li>
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-phone ml-2 text-purple-400"></i>
                            +972 59-748-1907
                        </li>
                        <li class="flex space-x-4 space-x-reverse mt-4">
                            <a href="#" class="text-gray-400 hover:text-purple-400 transition text-xl">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-purple-400 transition text-xl">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-purple-400 transition text-xl">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 بدّل. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
    
    @stack('scripts')
</body>
</html>
