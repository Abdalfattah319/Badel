<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\SwapRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم للمستخدم
     */
    public function index()
    {
        $user = Auth::user();
        
        // إحصائيات المستخدم
        $stats = [
            'total_items' => $user->items()->count(),
            'pending_sent' => $user->sentSwapRequests()->where('status', 'pending')->count(),
            'pending_received' => SwapRequest::whereHas('requestedItem', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'pending')->count(),
            'completed_swaps' => $user->sentSwapRequests()->where('status', 'completed')->count(),
        ];
        
        // آخر السلع المضافة
        $recentItems = $user->items()->latest()->take(5)->get();
        
        // آخر طلبات التبادل المستلمة
        $recentReceivedRequests = SwapRequest::with(['offeredItem', 'requestedItem', 'requester'])
            ->whereHas('requestedItem', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        // آخر طلبات التبادل المرسلة
        $recentSentRequests = $user->sentSwapRequests()
            ->with(['offeredItem', 'requestedItem'])
            ->latest()
            ->take(5)
            ->get();
        
        // return view('dashboard', compact('stats', 'recentItems', 'recentReceivedRequests', 'recentSentRequests'));
        return view('dashboard', compact('stats', 'recentItems', 'recentReceivedRequests', 'recentSentRequests'));
    }
}
