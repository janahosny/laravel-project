<?php

namespace App\Http\Controllers;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Milon\Barcode\Facades\DNS1D;

use Illuminate\Support\Str;

use App\Models\Category;
use App\Models\Product;
use App\Models\ِCategory;
use Illuminate\Http\Request;
use Milon\Barcode\DNS1D as BarcodeDNS1D;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $products = Product::all();
    //     return view('products' , ["products" => $products]);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cat = Category::all();
        // dd($cat);
       return view('products/addProducts' , ["cat"=>$cat]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name = request()->name;
        $price = request()->price;
        $quantity = request()->quantity;
        $description = request()->description;
        $catid = request()->catid;
        request()->validate([
            'name' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'description' => 'required',
            'img' => 'required|image',
            // 'catid' => 'required',
    ]);
       
        $pro = new Product;
        $path = $request->img->move('uploads' , 
        Str::uuid()->toString(). '-' . $request->img->getClientOriginalName());
        $pro->img = $path;
        $pro->name = $name;
        $pro->price = $price;
        $pro->quantity = $quantity;
        $pro->decription = $description;
        // $pro->img = $img;
        $pro->category_id = $catid;
        // $pro->save();
        // return to_route('products.create');
        $pro->save();
        return redirect()->route('products.create')->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($catid = null)
    {
        $categories = Category::all();

    if (is_null($catid)) {

        // $products = Product::all();
        $products = Product::paginate(6);
    } else {
        // $products = Product::where('category_id', $catid)->get();
        $products = Product::where('category_id', $catid)->paginate(3);

        // لو الكاتيجوري مش موجودة أو مفيش منتجات
        if ($products->isEmpty()) {
            abort(403, 'No products found for this category');
        }
    }

    return view('products', [
        'products'   => $products,
        'categories' => $categories
    ]);
    }
    //     public function showProducts($id)
    // {
    //     $single = Product::where("category_id" , $id)->get();
    //     return view('details' , ['single'=>$single]);
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cat = Category::all();
        $pro = Product::findOrFail($id);
        // dd($pro);
        // QrCode::generate('Hello,World');
        $qr =QrCode::size(200)->generate('www.jana.com');
        $barcode = DNS1D::getBarcodePNG('987654321', 'C39');

        // dd($qr);
        return view('products.edit' , ["cat" => $cat , "product"=>$pro ,"QrCode"=>$qr,"barcode"=>$barcode]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pro = Product::findOrFail($id);
        $name = request()->name;
        $price = request()->price;
        $quantity = request()->quantity;
        $description = request()->description;
        // $img = request()->file('img');
        $catid = request()->catid;
        request()->validate([
            'name' => 'required',
            'price' => 'required',
            'quantity' => 'required',
            'description' => 'required',
            'img' => 'required',
            // 'catid' => 'required',
    ]);
        $pro->img = $request->img->move("uploads" , Str::uuid()->toString()."-".$request->img->getClientOriginalName());
        $pro->name = $name;
        $pro->price = $price;
        $pro->quantity = $quantity;
        $pro->decription = $description;
        // $pro->img = asset('assets/img/products/' . $img);
        $pro->category_id = $catid;
        // $pro->save();
        // return to_route('products.create');
        $pro->save();
        return to_route('products.show');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $single = Product::findOrFail($id);
        $single->delete();
        return to_route('products.show');
    }
    public function productsTable(){
        $products  = Product::paginate(3);
        return view('products.productsTable' , ['products'=>$products]);
    }

    public function details(string $id){
        $p = Product::find($id);
        $catid = $p->category_id;
        $related = Product::where("category_id" , $catid)->where('id' , '!=' , $id)->inRandomOrder()->limit(3)->get();
        return view('details' , ["single"=>$p , "related"=>$related]);
    }

}
