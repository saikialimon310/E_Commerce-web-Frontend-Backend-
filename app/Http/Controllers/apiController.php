<?php

namespace App\Http\Controllers;

use App\Models\carts;
use App\Models\orders;
use App\Models\product;
use App\Models\productCatagory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class apiController extends Controller
{
    public function productCat(){
        $categories = productCatagory::get();

        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }

    public function products(Request $request){
        if($request->category == 0){
            $products = product::get();
        }else{
            $products = product::where('category_id',$request->category)->get();
        }

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }


    public function sinProducts(Request $request){
        $products = product::where('id',$request->product)->first();

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1'
    ]);

    Cart::updateOrCreate(
        ['user_id' => $request->user_id, 'product_id' => $request->product_id],
        ['quantity' => DB::raw('quantity + '.$request->quantity)]
    );

    return response()->json(['status' => true, 'message' => 'Added to cart']);
}


public function addToCart(Request $request)
{
    if (!Auth::guard('sanctum')->check()) {
        return response()->json([
            'status' => false,
            'message' => 'User not authenticated',
        ], 401);
    }
    $user = Auth::guard('sanctum')->user();
    $data=[
        'product_id' =>	$request->product,
        'user_id'	=> $user->id,
        'quantity'  => $request->quantity,
        // 'price'     =>
        // 'total_price' =>
    ];
    carts::create($data);

    return response()->json(['status' => 'successfull']);
}


public function buyNow(Request $request){
    if (!Auth::guard('sanctum')->check()) {
        return response()->json([
            'status' => false,
            'message' => 'User not authenticated',
        ], 401);
    }
    $user = Auth::guard('sanctum')->user();
    // product_id: product.id,
    //   quantity,
    //   location:
    $products = product::where('id',$request->product_id)->first();
    $data=[
        'user_id' =>$user->id,
        'product_id' =>	$request->product_id,
        'product_price'	=> $products->price,
        'product_quantity' => $request->quantity,
        'total_price' => ($products->price*$request->quantity),
        'location' => $request->location,
        'status' => 'ordered',
    ];

    orders::create($data);

    return response()->json(['status' => $data]);
}

public function buyAll(Request $request){
    if (!Auth::guard('sanctum')->check()) {
        return response()->json([
            'status' => false,
            'message' => 'User not authenticated',
        ], 401);
    }
    $user = Auth::guard('sanctum')->user();
    $cart = carts::where('user_id',$user->id)->get();
    foreach($cart as $c){
        $products = product::where('id',$c->product_id)->first();
        $data=[
            'user_id' =>$user->id,
            'product_id' =>	$products->id,
            'product_price'	=> $products->price,
            'product_quantity' => $c->quantity,
            'total_price' => ($products->price*$c->quantity),
            'location' => $request->location,
            'status' => 'ordered',
        ];
        orders::create($data);
    }
    $cart = carts::where('user_id',$user->id)->delete();

    return response()->json(['status' => $data]);
}

public function myCart(){
    // if (!Auth::guard('sanctum')->check()) {
    //     return response()->json([
    //         'status' => false,
    //         'message' => 'User not authenticated',
    //     ], 401);
    // }
    $user = Auth::guard('sanctum')->user();
    $cart = carts::with('product')->where('user_id',$user->id)->orderBy('id','DESC')->get();
    return response()->json([
            'status' => true,
            'data' => $cart
    ]);
}

public function myOrders(){
    // if (!Auth::guard('sanctum')->check()) {
    //     return response()->json([
    //         'status' => false,
    //         'message' => 'User not authenticated',
    //     ], 401);
    // }
    $user = Auth::guard('sanctum')->user();
    $orders = orders::with('product')->where('user_id',$user->id)->orderBy('id','DESC')->get();
    return response()->json([
            'status' => true,
            'data' => $orders
    ]);
}

}
