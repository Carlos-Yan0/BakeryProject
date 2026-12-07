<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $orders = Order::with('items.product')->get();

        return view('orders.index', ['orders' => $orders]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
           'total' => 'required|decimal:2|min:0',
           'products' => 'array|required|min:1',
           'products.*.id' => 'required|distinct|integer|exists:products,id',
           'products.*.quantity' => 'required|decimal:0,3|min:0.1',
        ]);

        $result = $this->validateTotal($validated['products']);
        $items = $result['items'];

        $total = $result['total'];
        if(bccomp($total, $validated['total'], 2) !== 0){
            return redirect()->route('pos.index')->with('failed', "total doesn't match");
        }
        
        $order = [
            'total' => $total,
            'user_id' => Auth::id(),
        ];

        DB::transaction(function () use ($order, $items){
            $createdOrder = Order::create($order);
            $this->decreaseStock($items);
            $createdOrder->items()->createMany($items);
        });

        return redirect()->route('pos.index')->with('success', 'order created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function validateTotal(Array $products): array
    {
        $total = '0.00';
        $items = [];

        foreach($products as $item){
            $product = Product::findOrFail($item['id']);

            $subtotal = bcmul(
                (string) $item['quantity'], (string) $product->price, 5
            );

            $total = bcadd($total, $subtotal, 5);

            $items[] = [
                'product_id' => $product->id,
                'product_quantity' => $item['quantity'],
                'unit_price' => $product->price,
            ];
        }
        return ['total' => $total, 'items' => $items];
    }

    private function decreaseStock(array $items): void
    {
        foreach($items as $item){
                $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($item['product_id']);
                $quantity = (string) $item['product_quantity'];

                if(!$product->active || bccomp($product->stock, $quantity, 3) < 0){
                    throw ValidationException::withMessages([
                        'products' => 'this product is inactive or doesnt have enough stock',
                    ]);
                }

                $newStock = bcsub($product->stock, $quantity, 3);

                $product->update(['stock' => $newStock]);
            }
    }
}
