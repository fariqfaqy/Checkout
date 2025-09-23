<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function cart()
    {
        return view('cart');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        // Enhanced response for AJAX requests
        if(request()->expectsJson()) {
            $cartCount = count($cart);
            $total = array_sum(array_map(function($item) {
                return $item['price'] * $item['quantity'];
            }, $cart));

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_count' => $cartCount,
                'cart_total' => number_format($total, 2),
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image
                ]
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');

            if(isset($cart[$request->id])) {
                $cart[$request->id]["quantity"] = $request->quantity;
                session()->put('cart', $cart);

                // Calculate new totals
                $total = array_sum(array_map(function($item) {
                    return $item['price'] * $item['quantity'];
                }, $cart));

                $subtotal = $cart[$request->id]['price'] * $request->quantity;

                // Enhanced JSON response
                if($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Cart updated successfully',
                        'subtotal' => number_format($subtotal, 2),
                        'total' => number_format($total, 2),
                        'quantity' => $request->quantity
                    ]);
                }

                session()->flash('success', 'Cart updated successfully');
            } else {
                if($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Product not found in cart'
                    ], 404);
                }
            }
        } else {
            if($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request parameters'
                ], 400);
            }
        }
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');

            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);

                // Calculate new total
                $total = array_sum(array_map(function($item) {
                    return $item['price'] * $item['quantity'];
                }, $cart));

                // Enhanced JSON response
                if($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Product removed successfully',
                        'cart_total' => number_format($total, 2),
                        'cart_count' => count($cart)
                    ]);
                }

                session()->flash('success', 'Product removed successfully');
            } else {
                if($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Product not found in cart'
                    ], 404);
                }
            }
        } else {
            if($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product ID is required'
                ], 400);
            }
        }
    }

    /**
     * Get cart information for AJAX requests
     *
     * @return response()
     */
    public function getCartInfo()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        return response()->json([
            'cart_count' => count($cart),
            'cart_total' => number_format($total, 2),
            'cart_items' => $cart
        ]);
    }

    /**
     * Clear entire cart
     *
     * @return response()
     */
    public function clearCart()
    {
        session()->forget('cart');

        if(request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Cart cleared successfully');
    }
}
