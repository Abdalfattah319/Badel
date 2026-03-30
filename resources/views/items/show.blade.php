@extends('layouts.app')

@section('title', $item->name)

@section('content')

<!-- Breadcrumb -->
<section class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="flex items-center text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-purple-600 transition">
                <i class="fas fa-home ml-1"></i>
                الرئيسية
            </a>
            <i class="fas fa-chevron-left mx-3 text-gray-400 text-xs"></i>
            <a href="{{ route('items.index') }}" class="hover:text-purple-600 transition">السلع</a>
            <i class="fas fa-chevron-left mx-3 text-gray-400 text-xs"></i>
            <span class="text-purple-600 font-semibold">{{ $item->name }}</span>
        </nav>
    </div>
</section>

<!-- Item Details Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-7xl mx-auto">
            
            <!-- Image Gallery -->
            <div class="space-y-4">
                <!-- Main Image -->
                <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-purple-100 to-purple-200">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             alt="{{ $item->name }}" 
                             class="w-full h-96 lg:h-[500px] object-cover"
                             id="mainImage">
                    @else
                        <div class="w-full h-96 lg:h-[500px] flex items-center justify-center">
                            <i class="fas fa-box text-purple-400 text-9xl"></i>
                        </div>
                    @endif
                    
                    <!-- Condition Badge -->
                    <div class="absolute top-4 right-4">
                        <span class="{{ $item->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-5 py-2 rounded-full font-bold shadow-lg text-sm">
                            <i class="fas {{ $item->condition == 'new' ? 'fa-box' : 'fa-recycle' }} ml-1"></i>
                            {{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                        </span>
                    </div>
                    
                    <!-- Favorite Button -->
                    <button class="absolute top-4 left-4 bg-white bg-opacity-90 hover:bg-opacity-100 w-12 h-12 rounded-full flex items-center justify-center transition shadow-lg group">
                        <i class="far fa-heart text-purple-600 text-xl group-hover:fas"></i>
                    </button>
                </div>
                
                <!-- Thumbnail Gallery (if needed in future) -->
                <div class="hidden grid-cols-4 gap-3">
                    <div class="rounded-lg overflow-hidden cursor-pointer border-2 border-purple-600">
                        <img src="https://via.placeholder.com/150" alt="Thumbnail" class="w-full h-20 object-cover">
                    </div>
                </div>
            </div>
            
            <!-- Item Information -->
            <div class="space-y-6">
                <!-- Title and Actions -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-3 leading-tight">{{ $item->name }}</h1>
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center">
                            <i class="far fa-clock ml-1"></i>
                            أضيفت {{ $item->created_at->diffForHumans() }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-eye ml-1"></i>
                            125 مشاهدة
                        </span>
                    </div>
                </div>
                
                <!-- Owner Info Card -->
                <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-2xl p-6 border border-purple-100">
                    <h3 class="text-sm font-bold text-gray-600 mb-3 uppercase tracking-wide">مالك السلعة</h3>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="bg-gradient-to-br from-purple-500 to-purple-700 w-14 h-14 rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-user text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">{{ $item->user->name ?? 'غير معروف' }}</h4>
                                <p class="text-gray-500 text-sm">عضو منذ {{ $item->user->created_at->format('Y') ?? '2025' }}</p>
                            </div>
                        </div>
                        <button class="bg-white text-purple-600 px-5 py-2 rounded-full font-bold hover:bg-purple-50 transition shadow-md text-sm">
                            <i class="fas fa-user-circle ml-1"></i>
                            الملف الشخصي
                        </button>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-align-right text-purple-600 ml-2"></i>
                        وصف السلعة
                    </h3>
                    <p class="text-gray-700 leading-relaxed text-lg whitespace-pre-line">{{ $item->description }}</p>
                </div>
                
                <!-- Item Details -->
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-purple-600 ml-2"></i>
                        تفاصيل إضافية
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-gray-500 text-sm mb-1">الحالة</p>
                            <p class="font-bold text-gray-800">{{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}</p>
                        </div>
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-gray-500 text-sm mb-1">تاريخ الإضافة</p>
                            <p class="font-bold text-gray-800">{{ $item->created_at->format('Y/m/d') }}</p>
                        </div>
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-gray-500 text-sm mb-1">رقم السلعة</p>
                            <p class="font-bold text-gray-800">#{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="bg-white rounded-xl p-4">
                            <p class="text-gray-500 text-sm mb-1">الموقع</p>
                            <p class="font-bold text-gray-800">الرياض، السعودية</p>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="space-y-3 pt-4">
                    @auth
                        @if($item->user_id == Auth::id())
                            <!-- Owner Actions -->
                            <a href="{{ route('items.edit', $item) }}" class="w-full bg-blue-500 text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-3">
                                <i class="fas fa-edit text-2xl"></i>
                                <span>تعديل السلعة</span>
                            </a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه السلعة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-500 text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-3">
                                    <i class="fas fa-trash text-2xl"></i>
                                    <span>حذف السلعة</span>
                                </button>
                            </form>
                        @else
                            <!-- Swap Request Button -->
                            <a href="{{ route('swaps.create', $item) }}" class="w-full btn-gradient text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-3">
                                <i class="fas fa-exchange-alt text-2xl"></i>
                                <span>طلب تبديل هذه السلعة</span>
                            </a>
                        @endif
                    @else
                        <!-- Guest User -->
                        <a href="{{ route('login') }}" class="w-full btn-gradient text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-sign-in-alt text-2xl"></i>
                            <span>سجل دخول لطلب التبديل</span>
                        </a>
                    @endauth
                    
                    <div class="grid grid-cols-2 gap-3">
                        <button class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition flex items-center justify-center gap-2">
                            <i class="fas fa-comment-alt"></i>
                            <span>مراسلة المالك</span>
                        </button>
                        <button class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition flex items-center justify-center gap-2">
                            <i class="fas fa-share-alt"></i>
                            <span>مشاركة</span>
                        </button>
                    </div>
                </div>
                
                <!-- Warning Message -->
                <div class="bg-yellow-50 border-r-4 border-yellow-400 p-4 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-bold text-yellow-800 mb-1">تنبيه هام</h4>
                            <p class="text-yellow-700 text-sm leading-relaxed">
                                تأكد من فحص السلعة جيداً قبل إتمام عملية التبديل. نحن غير مسؤولين عن أي مشاكل قد تحدث بعد التبديل.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Similar Items Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-boxes text-purple-600 ml-3"></i>
                    سلع مشابهة
                </h2>
                <a href="{{ route('items.index') }}" class="text-purple-600 hover:text-purple-700 font-bold flex items-center gap-2">
                    عرض الكل
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    // Get similar items (excluding current item)
                    $similarItems = App\Models\Item::where('id', '!=', $item->id)
                                                   ->where('condition', $item->condition)
                                                   ->latest()
                                                   ->take(4)
                                                   ->get();
                @endphp
                
                @forelse($similarItems as $similarItem)
                    <a href="{{ route('items.show', $similarItem->id) }}" class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover block">
                        <div class="relative">
                            @if($similarItem->image)
                                <img src="{{ asset('storage/' . $similarItem->image) }}" 
                                     alt="{{ $similarItem->name }}" 
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                                    <i class="fas fa-box text-purple-400 text-5xl"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 right-3 {{ $similarItem->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-3 py-1 rounded-full text-xs font-bold">
                                {{ $similarItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-1">{{ $similarItem->name }}</h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($similarItem->description, 60) }}</p>
                            <div class="flex items-center text-gray-500 text-sm">
                                <i class="fas fa-user ml-1"></i>
                                {{ $similarItem->user->name ?? 'غير معروف' }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-8">
                        <i class="fas fa-box-open text-gray-300 text-5xl mb-3"></i>
                        <p class="text-gray-500">لا توجد سلع مشابهة</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">هل لديك سلعة للتبديل؟</h2>
        <p class="text-xl text-purple-100 mb-6 max-w-2xl mx-auto">
            أضف سلعتك الآن واحصل على عروض تبديل من آلاف المستخدمين
        </p>
        <a href="{{ route('items.create') }}" class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-2xl inline-flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            <span>أضف سلعتك الآن</span>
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

@push('scripts')
<script>
    // Share functionality
    document.querySelector('.fa-share-alt').parentElement.addEventListener('click', function() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $item->name }}',
                text: '{{ Str::limit($item->description, 100) }}',
                url: window.location.href
            }).catch(err => console.log('Error sharing:', err));
        } else {
            // Fallback - copy to clipboard
            navigator.clipboard.writeText(window.location.href);
            alert('تم نسخ الرابط!');
        }
    });
</script>
@endpush
