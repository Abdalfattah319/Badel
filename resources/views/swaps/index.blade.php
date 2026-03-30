@extends('layouts.app')

@section('title', 'طلبات التبادل')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto text-center">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-exchange-alt text-white text-4xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">طلبات التبادل</h1>
            <p class="text-xl text-purple-100">إدارة جميع طلبات التبديل المرسلة والمستلمة</p>
        </div>
    </div>
</section>

<!-- Tabs Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            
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

            <!-- Tabs Navigation -->
            <div class="bg-white rounded-t-2xl shadow-lg overflow-hidden">
                <div class="flex border-b border-gray-200">
                    <button class="tab-btn active flex-1 px-6 py-4 font-bold text-lg transition" data-tab="received">
                        <i class="fas fa-inbox ml-2"></i>
                        الطلبات المستلمة
                        @if($receivedRequests->where('status', 'pending')->count() > 0)
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full mr-2">{{ $receivedRequests->where('status', 'pending')->count() }}</span>
                        @endif
                    </button>
                    <button class="tab-btn flex-1 px-6 py-4 font-bold text-lg transition" data-tab="sent">
                        <i class="fas fa-paper-plane ml-2"></i>
                        الطلبات المرسلة
                    </button>
                </div>

                <!-- Received Requests Tab -->
                <div id="received-tab" class="tab-content active p-6">
                    @forelse($receivedRequests as $request)
                        <div class="bg-gray-50 rounded-xl p-6 mb-4 hover:shadow-md transition">
                            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="bg-purple-500 w-12 h-12 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-lg text-gray-800">{{ $request->requester->name }}</h3>
                                            <p class="text-gray-500 text-sm">{{ $request->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        <div class="bg-white rounded-lg p-4 border-2 border-blue-200">
                                            <p class="text-xs text-gray-500 mb-2">يعرض عليك:</p>
                                            <div class="flex items-center gap-3">
                                                @if($request->offeredItem->image)
                                                    <img src="{{ asset('storage/' . $request->offeredItem->image) }}" 
                                                         alt="{{ $request->offeredItem->name }}" 
                                                         class="w-16 h-16 rounded-lg object-cover">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-800">{{ $request->offeredItem->name }}</h4>
                                                    <span class="text-xs {{ $request->offeredItem->condition == 'new' ? 'text-green-600' : 'text-blue-600' }}">
                                                        {{ $request->offeredItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-white rounded-lg p-4 border-2 border-purple-200">
                                            <p class="text-xs text-gray-500 mb-2">مقابل سلعتك:</p>
                                            <div class="flex items-center gap-3">
                                                @if($request->requestedItem->image)
                                                    <img src="{{ asset('storage/' . $request->requestedItem->image) }}" 
                                                         alt="{{ $request->requestedItem->name }}" 
                                                         class="w-16 h-16 rounded-lg object-cover">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-800">{{ $request->requestedItem->name }}</h4>
                                                    <span class="text-xs {{ $request->requestedItem->condition == 'new' ? 'text-green-600' : 'text-blue-600' }}">
                                                        {{ $request->requestedItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col gap-2 w-full lg:w-auto">
                                    @if($request->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-clock ml-1"></i>
                                            قيد الانتظار
                                        </span>
                                        <form action="{{ route('swaps.accept', $request) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-green-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-600 transition">
                                                <i class="fas fa-check ml-1"></i>
                                                قبول
                                            </button>
                                        </form>
                                        <form action="{{ route('swaps.reject', $request) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-red-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-red-600 transition">
                                                <i class="fas fa-times ml-1"></i>
                                                رفض
                                            </button>
                                        </form>
                                    @elseif($request->status == 'accepted')
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-check-circle ml-1"></i>
                                            مقبول
                                        </span>
                                    @elseif($request->status == 'rejected')
                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-times-circle ml-1"></i>
                                            مرفوض
                                        </span>
                                    @elseif($request->status == 'completed')
                                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-check-double ml-1"></i>
                                            مكتمل
                                        </span>
                                    @endif
                                    
                                    <a href="{{ route('swaps.show', $request) }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-bold hover:bg-gray-300 transition text-center">
                                        <i class="fas fa-eye ml-1"></i>
                                        التفاصيل
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">لا توجد طلبات مستلمة</p>
                        </div>
                    @endforelse
                </div>

                <!-- Sent Requests Tab -->
                <div id="sent-tab" class="tab-content p-6 hidden">
                    @forelse($sentRequests as $request)
                        <div class="bg-gray-50 rounded-xl p-6 mb-4 hover:shadow-md transition">
                            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="bg-blue-500 w-12 h-12 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-lg text-gray-800">إلى: {{ $request->requestedItem->user->name }}</h3>
                                            <p class="text-gray-500 text-sm">{{ $request->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        <div class="bg-white rounded-lg p-4 border-2 border-blue-200">
                                            <p class="text-xs text-gray-500 mb-2">سلعتك المعروضة:</p>
                                            <div class="flex items-center gap-3">
                                                @if($request->offeredItem->image)
                                                    <img src="{{ asset('storage/' . $request->offeredItem->image) }}" 
                                                         alt="{{ $request->offeredItem->name }}" 
                                                         class="w-16 h-16 rounded-lg object-cover">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-800">{{ $request->offeredItem->name }}</h4>
                                                    <span class="text-xs {{ $request->offeredItem->condition == 'new' ? 'text-green-600' : 'text-blue-600' }}">
                                                        {{ $request->offeredItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-white rounded-lg p-4 border-2 border-purple-200">
                                            <p class="text-xs text-gray-500 mb-2">السلعة المطلوبة:</p>
                                            <div class="flex items-center gap-3">
                                                @if($request->requestedItem->image)
                                                    <img src="{{ asset('storage/' . $request->requestedItem->image) }}" 
                                                         alt="{{ $request->requestedItem->name }}" 
                                                         class="w-16 h-16 rounded-lg object-cover">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-800">{{ $request->requestedItem->name }}</h4>
                                                    <span class="text-xs {{ $request->requestedItem->condition == 'new' ? 'text-green-600' : 'text-blue-600' }}">
                                                        {{ $request->requestedItem->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col gap-2 w-full lg:w-auto">
                                    @if($request->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-clock ml-1"></i>
                                            قيد الانتظار
                                        </span>
                                        <form action="{{ route('swaps.cancel', $request) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-red-600 transition">
                                                <i class="fas fa-trash ml-1"></i>
                                                إلغاء
                                            </button>
                                        </form>
                                    @elseif($request->status == 'accepted')
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-check-circle ml-1"></i>
                                            مقبول
                                        </span>
                                    @elseif($request->status == 'rejected')
                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-times-circle ml-1"></i>
                                            مرفوض
                                        </span>
                                    @elseif($request->status == 'completed')
                                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold text-center">
                                            <i class="fas fa-check-double ml-1"></i>
                                            مكتمل
                                        </span>
                                    @endif
                                    
                                    <a href="{{ route('swaps.show', $request) }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-bold hover:bg-gray-300 transition text-center">
                                        <i class="fas fa-eye ml-1"></i>
                                        التفاصيل
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i class="fas fa-paper-plane text-gray-300 text-6xl mb-4"></i>
                            <p class="text-gray-500 text-lg">لم ترسل أي طلبات بعد</p>
                            <a href="{{ route('items.index') }}" class="btn-gradient text-white px-6 py-3 rounded-full font-bold mt-4 inline-block">
                                <i class="fas fa-search ml-2"></i>
                                تصفح السلع
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Tabs functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.getAttribute('data-tab');
            
            // Remove active class from all tabs
            tabBtns.forEach(b => b.classList.remove('active', 'text-purple-600', 'border-b-4', 'border-purple-600'));
            tabContents.forEach(c => c.classList.add('hidden'));
            
            // Add active class to clicked tab
            btn.classList.add('active', 'text-purple-600', 'border-b-4', 'border-purple-600');
            document.getElementById(tabId + '-tab').classList.remove('hidden');
        });
    });
    
    // Set initial active state
    document.querySelector('.tab-btn.active').classList.add('text-purple-600', 'border-b-4', 'border-purple-600');
</script>
@endpush
