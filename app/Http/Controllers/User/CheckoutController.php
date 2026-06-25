<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Services\CartService;
use App\Http\Services\OrderService;
use App\Http\Services\PaymentService;
use App\Models\Address;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;
    protected $paymentService;

    public function __construct(CartService $cartService, OrderService $orderService, PaymentService $paymentService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart(auth()->user());
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة');
        }
        $addresses = auth()->user()->addresses;
        $paymentMethods = $this->paymentService->getPaymentMethods();
        return view('checkout.index', compact('cart', 'addresses', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cod,visa,wallet,instapay,vodafone_cash,fawry',
            'address_id' => 'required_without:new_city|exists:addresses,id',
            'notes' => 'nullable|string|max:500',
            'new_city' => 'required_without:address_id|string|max:255',
            'new_district' => 'required_with:new_city|string|max:255',
            'new_street' => 'required_with:new_city|string|max:255',
            'new_phone' => 'required_with:new_city|string|max:20',
        ]);

        if ($request->filled('new_city')) {
            $address = auth()->user()->addresses()->create([
                'city' => $request->new_city,
                'district' => $request->new_district,
                'street' => $request->new_street,
                'building' => $request->new_building,
                'apartment' => $request->new_apartment,
                'phone' => $request->new_phone,
                'notes' => $request->new_notes,
                'is_default' => auth()->user()->addresses()->count() === 0,
            ]);
            $request->merge(['address_id' => $address->id]);
        }

        $cart = $this->cartService->getCart(auth()->user());
        if ($cart->items->isEmpty()) {
            return back()->with('error', 'السلة فارغة');
        }

        $paymentMethod = $request->payment_method;
        $paymentResult = $this->paymentService->processPayment(null, $paymentMethod);

        if (!$paymentResult['success']) {
            return back()->with('error', $paymentResult['message']);
        }

        $order = $this->orderService->createOrder(auth()->user(), [
            'payment_method' => $paymentMethod,
            'address_id' => $request->address_id,
            'notes' => $request->notes,
            'transaction_id' => $paymentResult['transaction_id'] ?? null,
        ], $cart->items);

        return redirect()->route('user.orders.show', $order->id)
            ->with('success', 'تم إنشاء الطلب بنجاح! رقم الطلب: ' . $order->order_number);
    }
}
