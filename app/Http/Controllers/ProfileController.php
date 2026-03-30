<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * عرض نموذج تعديل الملف الشخصي
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * تحديث معلومات الملف الشخصي
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'required_with:new_password'],
            'new_password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.max' => 'الاسم يجب أن لا يتجاوز 255 حرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.unique' => 'البريد الإلكتروني مستخدم من قبل',
            'current_password.required_with' => 'يجب إدخال كلمة المرور الحالية',
            'new_password.confirmed' => 'كلمة المرور الجديدة غير متطابقة',
        ]);
        
        // تحديث الاسم والبريد الإلكتروني
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        // تحديث كلمة المرور إذا تم إدخالها
        if ($request->filled('new_password')) {
            // التحقق من كلمة المرور الحالية
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
            }
            
            $user->password = Hash::make($validated['new_password']);
        }
        
        $user->save();
        
        return redirect()->route('profile.edit')
            ->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    /**
     * حذف الحساب
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'يجب إدخال كلمة المرور',
            'password.current_password' => 'كلمة المرور غير صحيحة',
        ]);
        
        $user = Auth::user();
        
        Auth::logout();
        
        $user->delete();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'تم حذف الحساب بنجاح');
    }
}
