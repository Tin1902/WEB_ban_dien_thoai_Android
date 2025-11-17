<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Lấy data từ form
        $username = $request->input('ten_dang_nhap');
        $password = $request->input('mat_khau');

        // Truy vấn user có vai trò quản trị theo tên đăng nhập
        $user = User::where('tên_đăng_nhập', $username)
            ->where('vai_trò', 'quản_trị')
            ->first();

        // Kiểm tra mật khẩu text thô
        if ($user && $password == $user->mật_khẩu) {
            // Đăng nhập thành công, lưu vào session
            session(['quan_tri' => $user->toArray()]);
            return redirect('trang_chu'); // đường dẫn tới trang chính
        } else {
            // Thất bại, trả về lỗi
            return redirect('login')->with('error', 'Tên đăng nhập hoặc mật khẩu không đúng!');
        }
    }

    public function logout()
    {
        session()->forget('quan_tri');
        session()->flush();
        return redirect('login');
    }
}