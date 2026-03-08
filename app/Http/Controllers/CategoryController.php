<?php

namespace App\Http\Controllers;

use App\Models\Models\Category;
use App\Models\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function suggestProduct(Request $request)
    {
        $keyword = trim((string) $request->get('k', ''));

        if ($keyword === '' || mb_strlen($keyword) < 2) {
            return response()->json([]);
        }

        $products = Product::where('pro_active', Product::STATUS_PUBLIC)
            ->where('pro_name', 'like', '%' . $keyword . '%')
            ->orderBy('id', 'DESC')
            ->limit(6)
            ->get(['id', 'pro_name', 'pro_slug', 'pro_price', 'pro_sale', 'pro_image']);

        $suggestions = $products->map(function ($item) {
            $price = $item->pro_sale ?: $item->pro_price;

            return [
                'id' => $item->id,
                'name' => $item->pro_name,
                'image' => $item->pro_image,
                'price' => number_format((int) $price, 0, ',', '.'),
                'url' => route('get.detail.product', [$item->pro_slug, $item->id]),
            ];
        });

        return response()->json($suggestions);
    }

    public function getListProduct(Request $request){
        $url = $request->segment(2);
        $url = preg_split('/(-)/i', $url);

        if($id = array_pop($url)){
            $products = Product::where([
                'pro_category_id' => $id,
                'pro_active' => Product::STATUS_PUBLIC
            ]);
            if($request->price){
                $price = $request->price;
                switch($price){
                    case '1':
                        $products ->where('pro_price','<',1000000);
                        break;
                    case '2':
                        $products ->whereBetween('pro_price',[1000000,3000000]);
                        break;
                    case '3':
                        $products ->whereBetween('pro_price',[3000000,5000000]);
                        break;
                    case '4':
                        $products ->whereBetween('pro_price',[5000000,7000000]);
                        break;
                    case '5':
                        $products ->whereBetween('pro_price',[7000000,10000000]);
                        break;
                    case '6':
                        $products ->where('pro_price','>',10000000);
                        break;
                }
            }
            if($request->orderby){
                $orderby = $request->orderby;
                switch($orderby){
                    case 'desc':
                        $products->orderby('id','DESC');
                        break;
                    case 'asc':
                        $products->orderby('id','ASC');
                        break;
                    case 'price_max':
                        $products->orderby('pro_price','ASC');
                        break;
                    case 'price_min':
                        $products->orderby('pro_price','DESC');
                        break;
                }
            }
            $products = $products->simplePaginate(9);
            $cateProduct = Category::find($id);
            $viewData =[
                'products' => $products,
                'cateProduct' => $cateProduct
            ];
            return view('product.index',$viewData);
        }
        if($request->k){
            $products = Product::where([
                'pro_active' => Product::STATUS_PUBLIC
            ])->where('pro_name','like','%'.$request->k.'%');
            $products = $products->paginate(3);
            $viewData = [
                'products'=> $products
            ];
            return view('product.index',$viewData);
        }
        return redirect('/');
    }
}
