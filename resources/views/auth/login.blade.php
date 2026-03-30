@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-sign-in-alt text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">تسجيل الدخول</h1>
            <p class="text-xl text-purple-100">مرحباً بعودتك!</p>
        </div>
    </div>
</section>

<!-- Login Form -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            
            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-fade-in">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-2xl ml-3 mt-1"></i>
                        <div>
                            <p class="font-bold mb-2">يرجى تصحيح الأخطاء التالية:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <form action="{{ route('login') }}" method="POST" class="p-8">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-envelope text-purple-600 ml-2"></i>
                            البريد الإلكتروني
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="example@email.com"
                            required
                            autofocus
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-gray-800 font-bold mb-2 text-lg">
                            <i class="fas fa-lock text-purple-600 ml-2"></i>
                            كلمة المرور
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:outline-none transition text-lg"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                            >
                            <span class="mr-2 text-gray-700">تذكرني</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full btn-gradient text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition mb-4"
                    >
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        تسجيل الدخول
                    </button>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p class="text-gray-600">
                            ليس لديك حساب؟
                            <a href="{{ route('register') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                                إنشاء حساب جديد
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Back to Home -->
            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800 font-bold transition inline-flex items-center">
                    <i class="fas fa-arrow-right ml-2"></i>
                    العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
