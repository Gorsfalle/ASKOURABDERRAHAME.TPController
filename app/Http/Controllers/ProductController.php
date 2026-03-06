<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

private $products = [

[
'id' => 1,
'title' => 'HP 16',
'price' => 12000,
'image' => 'HP16.jpg'
],

[
'id' => 2,
'title' => 'HP 14',
'price' => 9000,
'image' => 'HP14.jpg'
],

[
'id' => 3,
'title' => 'Huawei Matebook',
'price' => 11000,
'image' => 'Huawei.jpg'
]

];

public function index()
{
return view('products.index',[
'products'=>$this->products
]);
}

public function show($id)
{

$product = collect($this->products)->firstWhere('id',$id);

if(!$product)
{
abort(404,"Produit introuvable");
}

return view('products.show',[
'product'=>$product
]);

}

}