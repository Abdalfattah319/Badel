@extends('layouts.app')

@section('title', 'طلب تبديل سلعة')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-exchange-alt text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">طلب تبديل سلعة</h1>
            <p class="text-xl text-purple-100">اختر سلعتك التي تريد عرضها مقابل هذه السلعة</p>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            
            <!-- Error Messages -->
            @if(session('error'))
                <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-2xl ml-3"></i>
                        <p class="font-bold">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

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

            <!-- Requested Item Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-bullseye text-purple-600 ml-3"></i>
                    السلعة المطلوبة
                </h2>
                
                <div class="flex flex-col md:flex-row gap-6 bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl p-6">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" 
                             alt="{{ $item->name }}" 
                             class="w-full md:w-48 h-48 rounded-xl object-cover shadow-lg">
                    @else
                        <div class="w-full md:w-48 h-48 bg-gradient-to-br from-purple-200 to-purple-300 rounded-xl flex items-center justify-center">
                            <i class="fas fa-box text-purple-600 text-6xl"></i>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $item->name }}</h3>
                        <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($item->description, 150) }}</p>
                        
                        <div class="flex flex-wrap gap-3">
                            <span class="{{ $item->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-4 py-2 rounded-full text-sm font-bold">
                                <i class="fas {{ $item->condition == 'new' ? 'fa-box' : 'fa-recycle' }} ml-1"></i>
                                {{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                            <span class="bg-gray-200 text-gray-700 px-4 py-2 rounded-full text-sm font-bold">
                                <i class="fas fa-user ml-1"></i>
                                {{ $item->user->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exchange Arrow -->
            <div class="text-center mb-8">
                <div class="bg-white w-16 h-16 rounded-full flex items-center justify-center mx-auto shadow-lg">
                    <i class="fas fa-exchange-alt text-purple-600 text-3xl"></i>
                </div>
            </div>

            <!-- Select Your Item Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-hand-holding text-purple-600 ml-3"></i>
                    اختر سلعتك للتبديل
                </h2>

                <form action="{{ route('swaps.store') }}" method="POST" id="swapForm">
                    @csrf
                    <input type="hidden" name="requested_item_id" value="{{ $item->id }}">
                    
                    @if($myItems->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg mb-6">ليس لديك أي سلع لعرضها</p>
                            <a href="{{ route('items.create') }}" class="btn-gradient text-white px-8 py-4 rounded-full font-bold text-lg inline-flex items-center gap-2">
                                <i class="fas fa-plus-circle"></i>
                                <span>أضف سلعة جديدة</span>
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            @foreach($myItems as $myItem)
                                <label class="cursor-pointer">
                                    <input type="radio" name="offered_item_id" value="{{ $myItem->id }}" class="peer sr-only" required>
                                    <div class="border-2 border-gray-300 rounded-xl p-4 transition peer-checked:border-purple-600 peer-checked:bg-purple-50 hover:border-purple-400 peer-checked:shadow-lg">
                                        <div class="flex gap-4">
                                            @if($myItem->image)
                                                <img src="{{ asset('storage/' . $myItem->image) }}" 
                                                     alt="{{ $myItem->name }}" 
                                                     class="w-24 h-24 rounded-lg object-cover">
                                            @else
                                                <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-box text-gray-400 text-3xl"></i>
                                                </div>
                                            @endif
                                            
                                            <div class="flex-1">
                                                <h4 class="font-bold text-lg text-gray-800 mb-2">{{ $myItem->name }}</h4>
                                                <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ Str::limit($myItem->description, 80) }}</p>
                                                <span class="text-xs {{ $myItem->condition == 'new' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }} px-3 py-1 rounded-full font-bold">
                                                    {{ $myItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                                </span>
                                            </div>
                                            
                                            <div class="flex items-center">
                                                <i class="fas fa-check-circle text-purple-600 text-2xl hidden peer-checked:block"></i>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <!-- Info Box -->
                        <div class="bg-blue-50 border-r-4 border-blue-500 p-4 rounded-lg mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>
                                <div>
                                    <h4 class="font-bold text-blue-900 mb-1">معلومات مهمة</h4>
                                    <ul class="text-blue-800 text-sm space-y-1">
                                        <li>• سيتم إرسال طلب التبديل إلى مالك السلعة</li>
                                        <li>• سيتم إشعارك عند قبول أو رفض الطلب</li>
                                        <li>• يمكنك إلغاء الطلب في أي وقت قبل الموافقة عليه</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                            <a href="{{ route('items.show', $item) }}" 
                               class="text-gray-600 hover:text-gray-800 font-bold transition inline-flex items-center">
                                <i class="fas fa-arrow-right ml-2"></i>
                                العودة للسلعة
                            </a>
                            
                            <button type="submit" 
                                    class="btn-gradient text-white px-8 py-4 rounded-full font-bold text-lg shadow-lg hover:shadow-xl transition inline-flex items-center gap-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>إرسال طلب التبديل</span>
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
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
    // Form validation
    document.getElementById('swapForm')?.addEventListener('submit', function(e) {
        const selectedItem = document.querySelector('input[name="offered_item_id"]:checked');
        if (!selectedItem) {
            e.preventDefault();
            alert('يرجى اختيار سلعة للتبديل');
        }
    });
</script>
@endpush
