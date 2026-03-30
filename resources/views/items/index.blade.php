@extends('layouts.app')

@section('title', 'جميع السلع المتاحة')

@section('content')

<!-- @if(session('success'))
<div class="alert-success">
    {{session('success')}}
</div>

@endif -->



<section class="gradient-bg text-white py-16">

    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-box-open text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">جميع السلع المتاحة</h1>
            <p class="text-xl text-purple-100 mb-8">تصفح واختر السلعة التي تناسبك</p>
            
            <!-- Search Bar -->
            <form action="{{ route('items.search') }}" method="GET" class="max-w-2xl mx-auto">
                <div class="flex gap-3">
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ $query ?? '' }}"
                        placeholder="ابحث عن سلعة..." 
                        class="flex-1 px-6 py-4 rounded-full text-gray-800 text-lg focus:outline-none focus:ring-4 focus:ring-purple-300"
                    >
                    <button 
                        type="submit" 
                        class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold hover:bg-purple-100 transition shadow-lg"
                    >
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Success Message -->
@if(session('success'))
<section class="py-4 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded-lg animate-fade-in flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-2xl ml-3"></i>
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-700 hover:text-green-900">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Filters and Stats Section -->
<section class="bg-white border-b border-gray-200 py-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <!-- Results Count -->
            <div class="text-gray-700">
                <i class="fas fa-box text-purple-600 ml-2"></i>
                <span class="font-bold">{{ $items->total() }}</span> سلعة متاحة
                @if(isset($query))
                    <span class="text-gray-500">- نتائج البحث عن: <span class="font-bold text-purple-600">"{{ $query }}"</span></span>
                @endif
            </div>
            
            <!-- Filter Buttons -->
            <div class="flex gap-3 flex-wrap justify-center">
                <button class="px-4 py-2 bg-purple-600 text-white rounded-full font-bold text-sm hover:bg-purple-700 transition">
                    <i class="fas fa-filter ml-1"></i>
                    الكل
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-full font-bold text-sm hover:bg-gray-300 transition">
                    <i class="fas fa-box ml-1"></i>
                    جديدة
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-full font-bold text-sm hover:bg-gray-300 transition">
                    <i class="fas fa-recycle ml-1"></i>
                    مستعملة
                </button>
            </div>
            
            <!-- Add Item Button -->
            <a href="{{ route('items.create') }}" class="btn-gradient text-white px-6 py-3 rounded-full font-bold text-sm shadow-lg inline-flex items-center">
                <i class="fas fa-plus-circle ml-2"></i>
                أضف سلعة
            </a>
        </div>
    </div>
</section>

<!-- Items Grid Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        
        @if($items->count() > 0)
            <!-- Items Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                @foreach($items as $item)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover animate-fade-in">
                        <!-- Item Image -->
                        <div class="relative">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" 
                                     alt="{{ $item->name }}" 
                                     class="w-full h-56 object-cover">
                                <img src="{{Storage::disk('public')->url($item->image)}}" alt="">
                            @else
                                <div class="w-full h-56 bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                                    <i class="fas fa-box text-purple-400 text-6xl"></i>
                                </div>
                            @endif
                            
                            <!-- Condition Badge -->
                            <span class="absolute top-3 right-3 {{ $item->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                {{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                            
                            <!-- Favorite Button -->
                            <button class="absolute top-3 left-3 bg-white bg-opacity-90 w-10 h-10 rounded-full flex items-center justify-center hover:bg-opacity-100 transition shadow-lg">
                                <i class="far fa-heart text-purple-600 text-lg"></i>
                            </button>
                        </div>
                        
                        <!-- Item Details -->
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-1">{{ $item->name }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $item->description }}</p>
                            
                            <!-- Owner Info -->
                            <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200">
                                <div class="flex items-center text-gray-500 text-sm">
                                    <div class="bg-purple-100 w-8 h-8 rounded-full flex items-center justify-center ml-2">
                                        <i class="fas fa-user text-purple-600 text-sm"></i>
                                    </div>
                                    <span class="font-semibold">{{ $item->user->name ?? 'غير معروف' }}</span>
                                </div>
                                <div class="text-gray-400 text-xs">
                                    <i class="far fa-clock ml-1"></i>
                                    <!-- {{-- $item->created_at->diffForHumans() --}} -->
                                  
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <button class="flex-1 bg-purple-600 text-white px-4 py-3 rounded-xl font-bold hover:bg-purple-700 transition text-sm">
                                    <i class="fas fa-exchange-alt ml-1"></i>
                                    طلب تبديل
                                </button>
                                <button class="bg-gray-100 text-gray-700 px-4 py-3 rounded-xl font-bold hover:bg-gray-200 transition text-sm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $items->links() }}
            </div>
            
        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="bg-gray-100 w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-box-open text-gray-400 text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">
                    @if(isset($query))
                        لا توجد نتائج للبحث
                    @else
                        لا توجد سلع متاحة حالياً
                    @endif
                </h3>
                <p class="text-gray-600 mb-6">
                    @if(isset($query))
                        جرب البحث بكلمات مختلفة أو تصفح جميع السلع
                    @else
                        كن أول من يضيف سلعة للتبديل
                    @endif
                </p>
                <div class="flex gap-3 justify-center">
                    @if(isset($query))
                        <a href="{{ route('items.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-full font-bold hover:bg-gray-700 transition">
                            <i class="fas fa-list ml-2"></i>
                            عرض جميع السلع
                        </a>
                    @endif
                    <a href="{{ route('items.create') }}" class="btn-gradient text-white px-6 py-3 rounded-full font-bold shadow-lg">
                        <i class="fas fa-plus-circle ml-2"></i>
                        أضف سلعة جديدة
                    </a>
                </div>
            </div>
        @endif
        
    </div>
</section>

<!-- Call to Action Section -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">لم تجد ما تبحث عنه؟</h2>
        <p class="text-xl text-purple-100 mb-6 max-w-2xl mx-auto">
            أضف سلعتك الآن وابدأ في استقبال عروض التبديل من المستخدمين الآخرين
        </p>
        <a href="{{ route('items.create') }}" class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-2xl inline-flex items-center">
            <i class="fas fa-plus-circle ml-2"></i>
            أضف سلعتك الآن
        </a>
    </div>
</section>

@endsection

@push('styles')
<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
