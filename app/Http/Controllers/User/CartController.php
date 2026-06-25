<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Services\CartService;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart(auth()->user());
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        try {
            $cart = $this->cartService->addItem(
                $request->product_id,
                $request->quantity,
                auth()->user()
            );

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إضافة المنتج إلى السلة',
                    'cart_count' => $cart->count,
                    'cart_total' => number_format($cart->total, 2),
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'تم إضافة المنتج إلى السلة');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ: ' . $e->getMessage(),
                ], 500);
            }
            return back()->with('error', 'حدث خطأ أثناء إضافة المنتج');
        }
    }

    public function update(Request $request, $itemId)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $cart = $this->cartService->updateQuantity($itemId, $request->quantity);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => $cart->count,
                'cart_total' => number_format($cart->total, 2),
                'item_subtotal' => number_format($cart->items->find($itemId)->quantity * $cart->items->find($itemId)->unit_price, 2),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function remove($itemId)
    {
        $cart = $this->cartService->removeItem($itemId);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج من السلة',
                'cart_count' => $cart->count,
                'cart_total' => number_format($cart->total, 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'تم حذف المنتج من السلة');
    }

    public function getCount()
    {
        $count = $this->cartService->getCartCount(auth()->user());
        return response()->json(['count' => $count]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'كود خصم غير صالح',
            ], 422);
        }

        $cart = $this->cartService->getCart(auth()->user());

        if ($coupon->min_order_amount && $cart->total < $coupon->min_order_amount) {
            return response()->json([
                'success' => false,
                'message' => 'الطلب لا يفي بالحد الأدنى للطلب: ' . number_format($coupon->min_order_amount, 2) . ' ج.م',
            ], 422);
        }

        $discount = round($cart->total * ($coupon->discount_percent / 100), 2);
        $newTotal = round($cart->total - $discount, 2);

        session(['coupon' => [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount_percent' => $coupon->discount_percent,
            'discount_amount' => $discount,
        ]]);

        return response()->json([
            'success' => true,
            'message' => 'تم تطبيق كود الخصم بنجاح!',
            'discount' => number_format($discount, 2),
            'new_total' => number_format($newTotal, 2),
        ]);
    }
}
