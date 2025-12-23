<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the cart
     */
    public function index()
    {
        if (Auth::check()) {
            // Logged in user - get from database
            $cartItems = Cart::with('product.primaryImage')
                ->where('user_id', Auth::id())
                ->get();
        } else {
            // Guest user - get from session
            $cartItems = $this->getSessionCart();
        }

        $subtotal = $cartItems->sum(function($item) {
            $product = $item instanceof Cart ? $item->product : $item['product'];
            $quantity = $item instanceof Cart ? $item->quantity : $item['quantity'];
            return $product->price * $quantity;
        });

        $taxRate = 8; // 8% tax
        $tax = ($subtotal * $taxRate) / 100;
        $shipping = $subtotal > 35 ? 0 : 5.99;
        $total = $subtotal + $tax + $shipping;

        return view('cart.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total'));
    }

    /**
     * Add item to cart (works for both guests and logged-in users)
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'customizations' => 'nullable|string'
        ]);

        $customizations = $request->customizations ? json_decode($request->customizations, true) : null;

        if (Auth::check()) {
            // Logged in user - save to database
            $cartItem = Cart::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $cartItem->quantity + $request->quantity,
                    'customizations' => $customizations ?? $cartItem->customizations
                ]);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'customizations' => $customizations
                ]);
            }
        } else {
            // Guest user - save to session
            $this->addToSessionCart($product, $request->quantity, $customizations);
        }

        return redirect()->back()
            ->with('success', 'Product added to cart successfully!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->update(['quantity' => $request->quantity]);

        return response()->json(['success' => true]);
    }

    /**
     * Remove item from cart
     */
    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        if (Auth::check()) {
            Cart::where('user_id', Auth::id())->delete();
        } else {
            Session::forget('cart');
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully');
    }

    /**
     * Get cart count
     */
    public function count()
    {
        if (Auth::check()) {
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $sessionCart = Session::get('cart', []);
            $count = array_sum(array_column($sessionCart, 'quantity'));
        }
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get session cart as collection with product objects
     */
    private function getSessionCart()
    {
        $sessionCart = Session::get('cart', []);
        $cartItems = collect();

        foreach ($sessionCart as $item) {
            $product = Product::with('primaryImage')->find($item['product_id']);
            if ($product) {
                $cartItems->push([
                    'id' => $item['product_id'],
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'customizations' => $item['customizations'] ?? null,
                    'is_session' => true
                ]);
            }
        }

        return $cartItems;
    }

    /**
     * Add item to session cart
     */
    private function addToSessionCart(Product $product, $quantity, $customizations = null)
    {
        $cart = Session::get('cart', []);
        
        // Check if product already in cart
        $existingIndex = null;
        foreach ($cart as $index => $item) {
            if ($item['product_id'] === $product->id) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            // Update quantity
            $cart[$existingIndex]['quantity'] += $quantity;
            if ($customizations) {
                $cart[$existingIndex]['customizations'] = $customizations;
            }
        } else {
            // Add new item
            $cart[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'customizations' => $customizations
            ];
        }

        Session::put('cart', $cart);
    }

    /**
     * Merge session cart into user cart after login
     */
    public static function mergeSessionCartToUser($userId)
    {
        $sessionCart = Session::get('cart', []);
        
        foreach ($sessionCart as $item) {
            $cartItem = Cart::where('user_id', $userId)
                ->where('product_id', $item['product_id'])
                ->first();

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $cartItem->quantity + $item['quantity']
                ]);
            } else {
                Cart::create([
                    'user_id' => $userId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'customizations' => $item['customizations'] ?? null
                ]);
            }
        }

        // Clear session cart after merging
        Session::forget('cart');
    }

    /**
     * Remove item from session cart
     */
    public function removeSessionItem(Request $request, $productId)
    {
        $cart = Session::get('cart', []);
        
        $cart = array_filter($cart, function($item) use ($productId) {
            return $item['product_id'] != $productId;
        });

        Session::put('cart', array_values($cart));

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart');
    }

    /**
     * Update session cart item quantity
     */
    public function updateSessionItem(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Session::get('cart', []);
        
        foreach ($cart as $index => $item) {
            if ($item['product_id'] == $productId) {
                $cart[$index]['quantity'] = $request->quantity;
                break;
            }
        }

        Session::put('cart', $cart);

        return response()->json(['success' => true]);
    }

    /**
     * Get cart data for modal (JSON response)
     */
    public function modalData()
    {
        if (Auth::check()) {
            $cartItems = Cart::with('product.primaryImage')
                ->where('user_id', Auth::id())
                ->get();
            
            $items = $cartItems->map(function($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => number_format($item->product->price, 2),
                    'quantity' => $item->quantity,
                    'total' => number_format($item->product->price * $item->quantity, 2),
                    'image' => $item->product->primaryImage?->image_url ?? asset('images/default-product.png'),
                    'is_session' => false
                ];
            });
            
            $subtotal = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });
            
            $count = $cartItems->sum('quantity');
        } else {
            $sessionCart = Session::get('cart', []);
            $items = collect();
            $subtotal = 0;
            $count = 0;
            
            foreach ($sessionCart as $item) {
                $product = Product::with('primaryImage')->find($item['product_id']);
                if ($product) {
                    $items->push([
                        'id' => $product->id,
                        'product_id' => $product->id,
                        'name' => $product->name,
                        'price' => number_format($product->price, 2),
                        'quantity' => $item['quantity'],
                        'total' => number_format($product->price * $item['quantity'], 2),
                        'image' => $product->primaryImage?->image_url ?? asset('images/default-product.png'),
                        'is_session' => true
                    ]);
                    $subtotal += $product->price * $item['quantity'];
                    $count += $item['quantity'];
                }
            }
        }

        return response()->json([
            'items' => $items,
            'subtotal' => number_format($subtotal, 2),
            'count' => $count
        ]);
    }
}