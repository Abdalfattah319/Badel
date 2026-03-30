<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // جلب أحدث السلع المتاحة (8 سلع)
        $items = Item::with('user') // تحميل بيانات المالك مع السلعة
                    ->latest() // ترتيب حسب الأحدث
                    ->take(8) // أخذ 8 سلع فقط
                    ->get();

        // حساب الإحصائيات
        $stats = [
            'total_items' => Item::count(), // إجمالي السلع
            'total_users' => User::count(), // إجمالي المستخدمين
            'total_swaps' => SwapRequest::where('status', 'completed')->count(), // عمليات التبديل المكتملة
        ];

        // إرسال البيانات للواجهة
        return view('home', compact('items', 'stats'));
    }

   

    /**
     * عرض جميع السلع
     * 
     * @return \Illuminate\View\View
     */
    public function allItems()
    {
        // جلب جميع السلع مع pagination
        $items = Item::with('user')
                    ->latest()
                    ->paginate(12); // 12 سلعة في كل صفحة
                   
        $success=session('success');

        return view('items.index', compact('items'));
    }

    /**
     * البحث عن السلع
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        // البحث في اسم السلعة أو الوصف
        $items = Item::with('user')
                    ->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%")
                    ->latest()
                    ->paginate(12);

        return view('items.index', compact('items', 'query'));
    }
    public function create(Item $items)
    {
        return view('create', compact('items'));

    }

    public function store(Request $request)
    {
        // التحقق من تسجيل دخول المستخدم
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول لإضافة سلعة');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'condition' => 'required|in:new,used',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'اسم السلعة مطلوب',
            'description.required' => 'وصف السلعة مطلوب',
            'condition.required' => 'حالة السلعة مطلوبة',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2MB',
        ]);
        
        $data = $validated;
        $data['user_id'] = auth()->id();
        
        // Debug: Check if user_id is set
        if (!$data['user_id']) {
            return redirect()->back()->with('error', 'خطأ: لم يتم تحديد المستخدم');
        }
        
        // رفع الصورة إذا كانت موجودة
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
            $data['image'] = $imagePath;
            
            // Debug: Show the stored path
            \Log::info('Image stored at: ' . $imagePath);
        }
        
        // Create item with explicit user_id
        $item = new Item();
        $item->name = $data['name'];
        $item->description = $data['description'];
        $item->condition = $data['condition'];
        $item->user_id = $data['user_id'];
        if (isset($data['image'])) {
            $item->image = $data['image'];
        }
        $item->save();
        
        return redirect()->route('items.index')->with('success', 'تم إضافة السلعة بنجاح');
    }

    /**
     * عرض تفاصيل سلعة واحدة
     * 
     * @param Item $item
     * @return \Illuminate\View\View
     */
    public function show(Item $item)
    {
        // تحميل بيانات المالك مع السلعة
        $item->load('user');
        
        return view('items.show', compact('item'));
    }

    /**
     * عرض نموذج تعديل السلعة
     * 
     * @param Item $item
     * @return \Illuminate\View\View
     */
    public function edit(Item $item)
    {
        // التحقق من أن المستخدم هو مالك السلعة
        if ($item->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل هذه السلعة');
        }
        
        return view('items.edit', compact('item'));
    }

    /**
     * تحديث السلعة
     * 
     * @param Request $request
     * @param Item $item
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Item $item)
    {
        // التحقق من أن المستخدم هو مالك السلعة
        if ($item->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل هذه السلعة');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'condition' => 'required|in:new,used',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'اسم السلعة مطلوب',
            'description.required' => 'وصف السلعة مطلوب',
            'condition.required' => 'حالة السلعة مطلوبة',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2MB',
        ]);
        
        $data = $validated;
        
        // رفع الصورة الجديدة إذا كانت موجودة
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            if ($item->image) {
                \Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }
        
        $item->update($data);
        
        return redirect()->route('items.show', $item)->with('success', 'تم تحديث السلعة بنجاح');
    }

    /**
     * حذف السلعة
     * 
     * @param Item $item
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Item $item)
    {
        // التحقق من أن المستخدم هو مالك السلعة
        if ($item->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بحذف هذه السلعة');
        }
        
        // حذف الصورة إذا كانت موجودة
        if ($item->image) {
            \Storage::disk('public')->delete($item->image);
        }
        
        $item->delete();
        
        return redirect()->route('dashboard')->with('success', 'تم حذف السلعة بنجاح');
    }
}
