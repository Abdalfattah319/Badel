<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\SwapRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwapRequestController extends Controller
{
    /**
     * عرض جميع طلبات التبادل للمستخدم الحالي
     */
    public function index()
    {
        $user = Auth::user();
        
        // طلبات التبادل التي أرسلها المستخدم
        $sentRequests = SwapRequest::with(['offeredItem', 'requestedItem', 'requester'])
            ->where('requester_id', $user->id)
            ->latest()
            ->get();
        
        // طلبات التبادل التي استلمها المستخدم (على سلعه)
        $receivedRequests = SwapRequest::with(['offeredItem', 'requestedItem', 'requester'])
            ->whereHas('requestedItem', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();
        
        return view('swaps.index', compact('sentRequests', 'receivedRequests'));
    }

    /**
     * عرض نموذج إنشاء طلب تبادل جديد
     */
    public function create(Item $item)
    {
        // التحقق من أن السلعة ليست للمستخدم الحالي
        if ($item->user_id == Auth::id()) {
            return redirect()->back()->with('error', 'لا يمكنك طلب تبديل سلعتك الخاصة');
        }
        
        // جلب سلع المستخدم الحالي
        $myItems = Item::where('user_id', Auth::id())->get();
        
        if ($myItems->isEmpty()) {
            return redirect()->route('items.create')
                ->with('error', 'يجب أن يكون لديك سلعة واحدة على الأقل لطلب التبديل');
        }
        
        return view('swaps.create', compact('item', 'myItems'));
    }

    /**
     * حفظ طلب تبادل جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'offered_item_id' => 'required|exists:items,id',
            'requested_item_id' => 'required|exists:items,id',
        ], [
            'offered_item_id.required' => 'يجب اختيار السلعة التي تريد عرضها',
            'offered_item_id.exists' => 'السلعة المعروضة غير موجودة',
            'requested_item_id.required' => 'يجب تحديد السلعة المطلوبة',
            'requested_item_id.exists' => 'السلعة المطلوبة غير موجودة',
        ]);
        
        // التحقق من أن السلعة المعروضة تخص المستخدم الحالي
        $offeredItem = Item::findOrFail($request->offered_item_id);
        if ($offeredItem->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'لا يمكنك عرض سلعة لا تملكها');
        }
        
        // التحقق من أن السلعة المطلوبة لا تخص المستخدم الحالي
        $requestedItem = Item::findOrFail($request->requested_item_id);
        if ($requestedItem->user_id == Auth::id()) {
            return redirect()->back()->with('error', 'لا يمكنك طلب تبديل سلعتك الخاصة');
        }
        
        // التحقق من عدم وجود طلب سابق بنفس السلع
        $existingRequest = SwapRequest::where('offered_item_id', $request->offered_item_id)
            ->where('requested_item_id', $request->requested_item_id)
            ->where('requester_id', Auth::id())
            ->where('status', 'pending')
            ->first();
        
        if ($existingRequest) {
            return redirect()->back()->with('error', 'لديك طلب تبديل قائم بالفعل لهذه السلعة');
        }
        
        // إنشاء طلب التبادل
        SwapRequest::create([
            'offered_item_id' => $request->offered_item_id,
            'requested_item_id' => $request->requested_item_id,
            'requester_id' => Auth::id(),
            'status' => 'pending',
        ]);
        
        return redirect()->route('swaps.index')
            ->with('success', 'تم إرسال طلب التبديل بنجاح! سيتم إشعارك عند الرد على الطلب.');
    }

    /**
     * عرض تفاصيل طلب تبادل محدد
     */
    public function show(SwapRequest $swap)
    {
        // التحقق من أن المستخدم له صلاحية عرض هذا الطلب
        $user = Auth::user();
        $isRequester = $swap->requester_id == $user->id;
        $isOwner = $swap->requestedItem->user_id == $user->id;
        
        if (!$isRequester && !$isOwner) {
            abort(403, 'غير مصرح لك بعرض هذا الطلب');
        }
        
        $swap->load(['offeredItem.user', 'requestedItem.user', 'requester']);
        
        return view('swaps.show', compact('swap', 'isRequester', 'isOwner'));
    }

    /**
     * قبول طلب التبادل
     */
    public function accept(SwapRequest $swap)
    {
        // التحقق من أن المستخدم هو مالك السلعة المطلوبة
        if ($swap->requestedItem->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'غير مصرح لك بقبول هذا الطلب');
        }
        
        // التحقق من أن الطلب في حالة الانتظار
        if ($swap->status != 'pending') {
            return redirect()->back()->with('error', 'هذا الطلب تم الرد عليه مسبقاً');
        }
        
        // تحديث حالة الطلب
        $swap->update(['status' => 'accepted']);
        
        return redirect()->route('swaps.show', $swap)
            ->with('success', 'تم قبول طلب التبديل! يمكنك الآن التواصل مع الطرف الآخر لإتمام عملية التبديل.');
    }

    /**
     * رفض طلب التبادل
     */
    public function reject(SwapRequest $swap)
    {
        // التحقق من أن المستخدم هو مالك السلعة المطلوبة
        if ($swap->requestedItem->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'غير مصرح لك برفض هذا الطلب');
        }
        
        // التحقق من أن الطلب في حالة الانتظار
        if ($swap->status != 'pending') {
            return redirect()->back()->with('error', 'هذا الطلب تم الرد عليه مسبقاً');
        }
        
        // تحديث حالة الطلب
        $swap->update(['status' => 'rejected']);
        
        return redirect()->route('swaps.index')
            ->with('success', 'تم رفض طلب التبديل.');
    }

    /**
     * إلغاء طلب التبادل (من قبل مقدم الطلب)
     */
    public function cancel(SwapRequest $swap)
    {
        // التحقق من أن المستخدم هو مقدم الطلب
        if ($swap->requester_id != Auth::id()) {
            return redirect()->back()->with('error', 'غير مصرح لك بإلغاء هذا الطلب');
        }
        
        // التحقق من أن الطلب في حالة الانتظار
        if ($swap->status != 'pending') {
            return redirect()->back()->with('error', 'لا يمكن إلغاء هذا الطلب');
        }
        
        // حذف الطلب
        $swap->delete();
        
        return redirect()->route('swaps.index')
            ->with('success', 'تم إلغاء طلب التبديل.');
    }

    /**
     * تأكيد إتمام عملية التبادل
     */
    public function complete(SwapRequest $swap)
    {
        // التحقق من أن المستخدم طرف في هذا التبادل
        $user = Auth::user();
        $isRequester = $swap->requester_id == $user->id;
        $isOwner = $swap->requestedItem->user_id == $user->id;
        
        if (!$isRequester && !$isOwner) {
            return redirect()->back()->with('error', 'غير مصرح لك بتأكيد هذا الطلب');
        }
        
        // التحقق من أن الطلب مقبول
        if ($swap->status != 'accepted') {
            return redirect()->back()->with('error', 'يجب أن يكون الطلب مقبولاً أولاً');
        }
        
        // تحديث حالة الطلب
        $swap->update(['status' => 'completed']);
        
        return redirect()->route('swaps.show', $swap)
            ->with('success', 'تم تأكيد إتمام عملية التبديل بنجاح!');
    }
}
