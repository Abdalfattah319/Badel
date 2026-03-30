@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')

<!-- Page Header -->
<section class="gradient-bg text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center gap-6">
                <div class="bg-white bg-opacity-20 backdrop-blur-lg w-20 h-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white text-4xl"></i>
                </div>
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-2">مرحباً، {{ Auth::user()->name }}</h1>
                    <p class="text-xl text-purple-100">إدارة سلعك وطلبات التبديل</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border-r-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl ml-3"></i>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Items -->
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-purple-600 text-2xl"></i>
                        </div>
                        <span class="text-4xl font-bold text-purple-600">{{ $stats['total_items'] }}</span>
                    </div>
                    <h3 class="text-gray-600 font-bold">إجمالي السلع</h3>
                </div>

                <!-- Pending Received -->
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-yellow-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-inbox text-yellow-600 text-2xl"></i>
                        </div>
                        <span class="text-4xl font-bold text-yellow-600">{{ $stats['pending_received'] }}</span>
                    </div>
                    <h3 class="text-gray-600 font-bold">طلبات قيد الانتظار</h3>
                </div>

                <!-- Pending Sent -->
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-blue-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-paper-plane text-blue-600 text-2xl"></i>
                        </div>
                        <span class="text-4xl font-bold text-blue-600">{{ $stats['pending_sent'] }}</span>
                    </div>
                    <h3 class="text-gray-600 font-bold">طلبات مرسلة</h3>
                </div>

                <!-- Completed Swaps -->
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-double text-green-600 text-2xl"></i>
                        </div>
                        <span class="text-4xl font-bold text-green-600">{{ $stats['completed_swaps'] }}</span>
                    </div>
                    <h3 class="text-gray-600 font-bold">تبديلات مكتملة</h3>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-bolt text-purple-600 ml-3"></i>
                    إجراءات سريعة
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('items.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-xl hover:shadow-lg transition text-center">
                        <i class="fas fa-plus-circle text-4xl mb-3"></i>
                        <h3 class="font-bold text-lg">إضافة سلعة جديدة</h3>
                    </a>
                    <a href="{{ route('items.index') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl hover:shadow-lg transition text-center">
                        <i class="fas fa-search text-4xl mb-3"></i>
                        <h3 class="font-bold text-lg">تصفح السلع</h3>
                    </a>
                    <a href="{{ route('swaps.index') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl hover:shadow-lg transition text-center">
                        <i class="fas fa-exchange-alt text-4xl mb-3"></i>
                        <h3 class="font-bold text-lg">طلبات التبديل</h3>
                    </a>
                </div>
            </div>

            <!-- Pending Received Requests -->
            @if($recentReceivedRequests->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-bell text-yellow-600 ml-3"></i>
                            طلبات تبديل جديدة
                        </h2>
                        <a href="{{ route('swaps.index') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                            عرض الكل <i class="fas fa-arrow-left mr-1"></i>
                        </a>
                    </div>

                    <div class="space-y-4">
                        @foreach($recentReceivedRequests as $request)
                            <div class="bg-yellow-50 border-r-4 border-yellow-400 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="bg-yellow-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800">{{ $request->requester->name }}</h4>
                                            <p class="text-gray-600 text-sm">يريد تبديل <strong>{{ $request->offeredItem->name }}</strong> مقابل <strong>{{ $request->requestedItem->name }}</strong></p>
                                            <p class="text-gray-500 text-xs mt-1">{{ $request->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('swaps.show', $request) }}" class="bg-yellow-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-yellow-600 transition whitespace-nowrap">
                                        <i class="fas fa-eye ml-1"></i>
                                        عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Recent Items -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-boxes text-purple-600 ml-3"></i>
                        سلعي الأخيرة
                    </h2>
                    <a href="{{ route('items.index') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                        عرض الكل <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>

                @if($recentItems->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($recentItems as $item)
                            <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition">
                                <div class="relative">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gradient-to-br from-purple-200 to-purple-300 flex items-center justify-center">
                                            <i class="fas fa-box text-purple-500 text-5xl"></i>
                                        </div>
                                    @endif
                                    <span class="{{ $item->condition == 'new' ? 'bg-green-500' : 'bg-blue-500' }} text-white px-3 py-1 rounded-full text-xs font-bold absolute top-3 right-3">
                                        {{ $item->condition == 'new' ? 'جديدة' : 'مستعملة' }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg text-gray-800 mb-2">{{ $item->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($item->description, 80) }}</p>
                                    <div class="flex gap-2">
                                        <a href="{{ route('items.show', $item) }}" class="flex-1 bg-purple-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-purple-600 transition text-center text-sm">
                                            <i class="fas fa-eye ml-1"></i>
                                            عرض
                                        </a>
                                        <a href="{{ route('items.edit', $item) }}" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-600 transition text-center text-sm">
                                            <i class="fas fa-edit ml-1"></i>
                                            تعديل
                                        </a>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه السلعة؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-600 transition text-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg mb-6">ليس لديك أي سلع بعد</p>
                        <a href="{{ route('items.create') }}" class="btn-gradient text-white px-8 py-4 rounded-full font-bold text-lg inline-flex items-center gap-2">
                            <i class="fas fa-plus-circle"></i>
                            <span>أضف سلعتك الأولى</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Recent Sent Requests -->
            @if($recentSentRequests->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-paper-plane text-blue-600 ml-3"></i>
                            طلبات التبديل المرسلة
                        </h2>
                        <a href="{{ route('swaps.index') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                            عرض الكل <i class="fas fa-arrow-left mr-1"></i>
                        </a>
                    </div>

                    <div class="space-y-4">
                        @foreach($recentSentRequests as $request)
                            <div class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            @if($request->status == 'pending')
                                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                                    <i class="fas fa-clock ml-1"></i>
                                                    قيد الانتظار
                                                </span>
                                            @elseif($request->status == 'accepted')
                                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                                    <i class="fas fa-check-circle ml-1"></i>
                                                    مقبول
                                                </span>
                                            @elseif($request->status == 'rejected')
                                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                                    <i class="fas fa-times-circle ml-1"></i>
                                                    مرفوض
                                                </span>
                                            @endif
                                            <span class="text-gray-500 text-xs">{{ $request->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-gray-700">طلب تبديل <strong>{{ $request->offeredItem->name }}</strong> مقابل <strong>{{ $request->requestedItem->name }}</strong></p>
                                    </div>
                                    <a href="{{ route('swaps.show', $request) }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-600 transition whitespace-nowrap">
                                        <i class="fas fa-eye ml-1"></i>
                                        التفاصيل
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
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
