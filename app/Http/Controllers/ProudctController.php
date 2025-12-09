<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Product::with(['category', 'admin']);

        
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->byCategory($request->category_id);
        }

      
        if ($request->has('status')) {
            if ($request->status == 'active') {
                $query->active();
            } elseif ($request->status == 'out_of_stock') {
                $query->where('stock_quantity', '<=', 0);
            }
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::active()->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('products.create', compact('categories'));
    }

    
    public function store(ProductRequest $request)
    {
        try {
            $data = $request->validated();

           
            if (empty($data['sku'])) {
                $data['sku'] = Product::generateSku();
            }

            
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

          
            $data['admin_id'] = auth('admin')->id() ?? 1; 

            $product = Product::create($data);

            return redirect()->route('products.show', $product->product_id)
                ->with('success', 'تم إنشاء المنتج بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إنشاء المنتج: ' . $e->getMessage())
                ->withInput();
        }
    }

    
    public function show($id)
    {
        $product = Product::with(['category', 'admin', 'promotions'])->findOrFail($id);
        return view('products.show', compact('product'));
    }

   
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::active()->get();
        return view('products.edit', compact('product', 'categories'));
    }

    
    public function update(ProductRequest $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $data = $request->validated();

            
            if ($request->hasFile('image')) {
                
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);

            return redirect()->route('products.show', $product->product_id)
                ->with('success', 'تم تحديث المنتج بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث المنتج: ' . $e->getMessage())
                ->withInput();
        }
    }

   
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);

           
            if ($product->orderItems()->exists()) {
                return redirect()->back()
                    ->with('error', 'لا يمكن حذف المنتج لأنه مرتبط بطلبات سابقة');
            }

            
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()->route('products.index')
                ->with('success', 'تم حذف المنتج بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حذف المنتج: ' . $e->getMessage());
        }
    }

    
    public function toggleStatus($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['is_active' => !$product->is_active]);

            return redirect()->back()
                ->with('success', 'تم تحديث حالة المنتج بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث الحالة');
        }
    }

   
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'operation' => 'required|in:add,subtract'
        ]);

        try {
            $product = Product::findOrFail($id);

            if ($request->operation == 'add') {
                $product->increaseStock($request->quantity);
                $message = 'تم زيادة المخزون بنجاح';
            } else {
                if ($product->hasStock($request->quantity)) {
                    $product->decreaseStock($request->quantity);
                    $message = 'تم تقليل المخزون بنجاح';
                } else {
                    return redirect()->back()
                        ->with('error', 'كمية المخزون غير كافية');
                }
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث المخزون');
        }
    }
}