@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20 animate-fade-in">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                بدّل سلعك القديمة بسلع جديدة
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-purple-100 max-w-3xl mx-auto leading-relaxed">
                منصة عربية مبتكرة تتيح لك تبادل السلع مع الآخرين بكل سهولة وأمان. وفّر المال واحصل على ما تحتاجه!
            </p>
            <div
                class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4 sm:space-x-reverse">
                <a href="#items"
                    class="btn-gradient text-white px-8 py-4 rounded-full font-bold text-lg shadow-2xl inline-flex items-center">
                    <i class="fas fa-search ml-2"></i>
                    تصفح السلع المتاحة
                </a>
                <a href="#"
                    class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-2xl inline-flex items-center">
                    <i class="fas fa-plus-circle ml-2"></i>
                    أضف سلعتك الآن
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 max-w-4xl mx-auto">
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-6">
                    <div class="text-4xl font-bold mb-2">{{ number_format($stats['total_items']) }}+</div>
                    <div class="text-purple-100">سلعة متاحة</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-6">
                    <div class="text-4xl font-bold mb-2">{{ number_format($stats['total_users']) }}+</div>
                    <div class="text-purple-100">مستخدم نشط</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-6">
                    <div class="text-4xl font-bold mb-2">{{ number_format($stats['total_swaps']) }}+</div>
                    <div class="text-purple-100">عملية تبديل ناجحة</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">لماذا تختار بدّل؟</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">نوفر لك تجربة تبادل آمنة وسهلة مع مميزات فريدة</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="text-center p-8 rounded-2xl hover:shadow-2xl transition card-hover bg-gradient-to-br from-purple-50 to-white">
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-shield-alt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">آمن ومضمون</h3>
                    <p class="text-gray-600 leading-relaxed">نظام حماية متقدم يضمن سلامة معاملاتك وبياناتك الشخصية</p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="text-center p-8 rounded-2xl hover:shadow-2xl transition card-hover bg-gradient-to-br from-blue-50 to-white">
                    <div
                        class="bg-gradient-to-br from-blue-500 to-blue-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-bolt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">سريع وسهل</h3>
                    <p class="text-gray-600 leading-relaxed">واجهة بسيطة تتيح لك إضافة سلعك وإتمام التبديل في دقائق</p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="text-center p-8 rounded-2xl hover:shadow-2xl transition card-hover bg-gradient-to-br from-green-50 to-white">
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">مجتمع نشط</h3>
                    <p class="text-gray-600 leading-relaxed">انضم لآلاف المستخدمين الذين يتبادلون السلع يومياً</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Items Section -->
    <section id="items" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">السلع المتاحة للتبديل</h2>
                <p class="text-xl text-gray-600">تصفح أحدث السلع المضافة واختر ما يناسبك</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($items as $item)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
                        <div class="relative">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                    class="w-full h-48 object-cover">
                                {{-- <img src="{{ Storage::disk('public')->url($item->image) }}" alt="{{ $item->name }}"
                                    class="w-full h-48 object-cover"> --}}
                            @else
                                <div
                                    class="w-full h-48 bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                                    <i class="fas fa-box text-purple-400 text-5xl"></i>
                                </div>
                            @endif
                            <span
                                class="absolute top-3 right-3 {{ $item->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-3 py-1 rounded-full text-sm font-bold">
                                {{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->name }}</h3>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($item->description, 60) }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-gray-500 text-sm">
                                    <i class="fas fa-user ml-1"></i>
                                    {{ $item->user->name ?? 'غير معروف' }}
                                </div>
                                <button
                                    class="bg-purple-600 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-purple-700 transition">
                                    طلب تبديل
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-xl">لا توجد سلع متاحة حالياً</p>
                        <a href="#"
                            class="inline-block mt-4 bg-purple-600 text-white px-6 py-3 rounded-full font-bold hover:bg-purple-700 transition">
                            كن أول من يضيف سلعة
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="#"
                    class="inline-flex items-center bg-purple-600 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-700 transition shadow-lg">
                    عرض جميع السلع
                    <i class="fas fa-arrow-left mr-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">كيف يعمل التطبيق؟</h2>
                <p class="text-xl text-gray-600">ثلاث خطوات بسيطة للبدء في التبديل</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Step 1 -->
                <div class="text-center relative">
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-700 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg text-white text-2xl font-bold">
                        1
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">أضف سلعتك</h3>
                    <p class="text-gray-600 leading-relaxed">قم بتصوير سلعتك وإضافة وصف مختصر لها</p>
                    <div class="hidden md:block absolute top-8 left-0 w-full h-0.5 bg-purple-200 -z-10"></div>
                </div>

                <!-- Step 2 -->
                <div class="text-center relative">
                    <div
                        class="bg-gradient-to-br from-blue-500 to-blue-700 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg text-white text-2xl font-bold">
                        2
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">ابحث عن سلعة</h3>
                    <p class="text-gray-600 leading-relaxed">تصفح السلع المتاحة واختر ما يناسبك</p>
                    <div class="hidden md:block absolute top-8 left-0 w-full h-0.5 bg-purple-200 -z-10"></div>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-700 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg text-white text-2xl font-bold">
                        3
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">أتمم التبديل</h3>
                    <p class="text-gray-600 leading-relaxed">أرسل طلب تبديل وانتظر موافقة المالك</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-bg text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">جاهز للبدء؟</h2>
            <p class="text-xl mb-8 text-purple-100 max-w-2xl mx-auto">
                انضم لآلاف المستخدمين واستمتع بتجربة تبديل فريدة
            </p>
            <a href="#"
                class="bg-white text-purple-600 px-10 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-2xl inline-flex items-center">
                <i class="fas fa-rocket ml-2"></i>
                ابدأ الآن مجاناً
            </a>
        </div>
    </section>

@endsection
