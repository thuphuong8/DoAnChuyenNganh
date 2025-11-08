<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // 🛒 Thêm sản phẩm vào giỏ
    public function addToCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        // Kiểm tra xem sản phẩm đã có trong giỏ chưa
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $product = Product::find($id);

            if (!$product) {
                return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');
            }

            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', '🛍️ Đã thêm sản phẩm vào giỏ hàng!');
    }

    // 🧹 Xoá sản phẩm khỏi giỏ
    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', '🗑️ Đã xoá sản phẩm!');
    }

    // 📋 Hiển thị giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }
}
