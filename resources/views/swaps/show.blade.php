@extends('layouts.app')

@section('title', 'تفاصيل طلب التبادل')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-file-alt text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">تفاصيل طلب التبادل</h1>
            <p class="text-xl text-purple-100">رقم الطلب: #{{ str_pad($swap->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>
    </div>
</section>

<!-- Details Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl ml-3"></i>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-2xl ml-3"></i>
                        <p class="font-bold">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Status Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">حالة الطلب</h2>
                        <p class="text-gray-500">تم الإنشاء {{ $swap->created_at->diffForHumans() }}</p>
                    </div>
                    
                    <div>
                        @if($swap->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-6 py-3 rounded-full text-lg font-bold inline-flex items-center gap-2">
                                <i class="fas fa-clock"></i>
                                قيد الانتظار
                            </span>
                        @elseif($swap->status == 'accepted')
                            <span class="bg-green-100 text-green-700 px-6 py-3 rounded-full text-lg font-bold inline-flex items-center gap-2">
                                <i class="fas fa-check-circle"></i>
                                مقبول
                            </span>
                        @elseif($swap->status == 'rejected')
                            <span class="bg-red-100 text-red-700 px-6 py-3 rounded-full text-lg font-bold inline-flex items-center gap-2">
                                <i class="fas fa-times-circle"></i>
                                مرفوض
                            </span>
                        @elseif($swap->status == 'completed')
                            <span class="bg-blue-100 text-blue-700 px-6 py-3 rounded-full text-lg font-bold inline-flex items-center gap-2">
                                <i class="fas fa-check-double"></i>
                                مكتمل
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                <div class="relative">
                    <div class="absolute right-4 top-0 bottom-0 w-1 bg-gray-200"></div>
                    
                    <div class="relative space-y-6">
                        <!-- Created -->
                        <div class="flex items-start gap-4">
                            <div class="bg-purple-500 w-8 h-8 rounded-full flex items-center justify-center z-10">
                                <i class="fas fa-plus text-white text-sm"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">تم إنشاء الطلب</h4>
                                <p class="text-gray-500 text-sm">{{ $swap->created_at->format('Y/m/d H:i') }}</p>
                            </div>
                        </div>

                        @if($swap->status != 'pending')
                            <!-- Status Change -->
                            <div class="flex items-start gap-4">
                                <div class="bg-{{ $swap->status == 'accepted' ? 'green' : ($swap->status == 'rejected' ? 'red' : 'blue') }}-500 w-8 h-8 rounded-full flex items-center justify-center z-10">
                                    <i class="fas fa-{{ $swap->status == 'accepted' ? 'check' : ($swap->status == 'rejected' ? 'times' : 'check-double') }} text-white text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">
                                        @if($swap->status == 'accepted')
                                            تم قبول الطلب
                                        @elseif($swap->status == 'rejected')
                                            تم رفض الطلب
                                        @else
                                            تم إتمام التبادل
                                        @endif
                                    </h4>
                                    <p class="text-gray-500 text-sm">{{ $swap->updated_at->format('Y/m/d H:i') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Swap Details -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Offered Item -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-hand-holding text-blue-600 ml-2"></i>
                        السلعة المعروضة
                    </h3>
                    
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 mb-4">
                        @if($swap->offeredItem->image)
                            <img src="{{ asset('storage/' . $swap->offeredItem->image) }}" 
                                 alt="{{ $swap->offeredItem->name }}" 
                                 class="w-full h-48 rounded-lg object-cover mb-4">
                        @else
                            <div class="w-full h-48 bg-blue-200 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-box text-blue-400 text-6xl"></i>
                            </div>
                        @endif
                        
                        <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $swap->offeredItem->name }}</h4>
                        <p class="text-gray-600 mb-3">{{ $swap->offeredItem->description }}</p>
                        
                        <div class="flex items-center justify-between">
                            <span class="{{ $swap->offeredItem->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-3 py-1 rounded-full text-sm font-bold">
                                {{ $swap->offeredItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                            <a href="{{ route('items.show', $swap->offeredItem) }}" class="text-blue-600 hover:text-blue-700 font-bold text-sm">
                                عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-2">المالك:</p>
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-500 w-10 h-10 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800">{{ $swap->offeredItem->user->name }}</h5>
                                <p class="text-gray-500 text-xs">{{ $swap->offeredItem->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Requested Item -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-bullseye text-purple-600 ml-2"></i>
                        السلعة المطلوبة
                    </h3>
                    
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 mb-4">
                        @if($swap->requestedItem->image)
                            <img src="{{ asset('storage/' . $swap->requestedItem->image) }}" 
                                 alt="{{ $swap->requestedItem->name }}" 
                                 class="w-full h-48 rounded-lg object-cover mb-4">
                        @else
                            <div class="w-full h-48 bg-purple-200 rounded-lg flex items-center justify-center mb-4">
                                <i class="fas fa-box text-purple-400 text-6xl"></i>
                            </div>
                        @endif
                        
                        <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $swap->requestedItem->name }}</h4>
                        <p class="text-gray-600 mb-3">{{ $swap->requestedItem->description }}</p>
                        
                        <div class="flex items-center justify-between">
                            <span class="{{ $swap->requestedItem->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-3 py-1 rounded-full text-sm font-bold">
                                {{ $swap->requestedItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                            </span>
                            <a href="{{ route('items.show', $swap->requestedItem) }}" class="text-purple-600 hover:text-purple-700 font-bold text-sm">
                                عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 text-sm mb-2">المالك:</p>
                        <div class="flex items-center gap-3">
                            <div class="bg-purple-500 w-10 h-10 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800">{{ $swap->requestedItem->user->name }}</h5>
                                <p class="text-gray-500 text-xs">{{ $swap->requestedItem->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">الإجراءات المتاحة</h3>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    @if($isOwner && $swap->status == 'pending')
                        <!-- Owner Actions -->
                        <form action="{{ route('swaps.accept', $swap) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-500 text-white px-6 py-4 rounded-xl font-bold text-lg hover:bg-green-600 transition shadow-lg">
                                <i class="fas fa-check ml-2"></i>
                                قبول الطلب
                            </button>
                        </form>
                        
                        <form action="{{ route('swaps.reject', $swap) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-red-500 text-white px-6 py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg">
                                <i class="fas fa-times ml-2"></i>
                                رفض الطلب
                            </button>
                        </form>
                    @elseif($isRequester && $swap->status == 'pending')
                        <!-- Requester Actions -->
                        <form action="{{ route('swaps.cancel', $swap) }}" method="POST" class="flex-1" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-500 text-white px-6 py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg">
                                <i class="fas fa-trash ml-2"></i>
                                إلغاء الطلب
                            </button>
                        </form>
                    @elseif($swap->status == 'accepted')
                        <!-- Complete Action -->
                        <form action="{{ route('swaps.complete', $swap) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-blue-500 text-white px-6 py-4 rounded-xl font-bold text-lg hover:bg-blue-600 transition shadow-lg">
                                <i class="fas fa-check-double ml-2"></i>
                                تأكيد إتمام التبادل
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('swaps.index') }}" class="flex-1 bg-gray-200 text-gray-700 px-6 py-4 rounded-xl font-bold text-lg hover:bg-gray-300 transition text-center">
                        <i class="fas fa-arrow-right ml-2"></i>
                        العودة للطلبات
                    </a>
                </div>

                @if($swap->status == 'accepted')
                    <div class="mt-6 bg-green-50 border-r-4 border-green-500 p-4 rounded-lg">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle text-green-600 text-xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-green-900 mb-1">تم قبول الطلب!</h4>
                                <p class="text-green-800 text-sm">يمكنك الآن التواصل مع الطرف الآخر لإتمام عملية التبديل. بعد إتمام التبديل، قم بتأكيد الإتمام.</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
