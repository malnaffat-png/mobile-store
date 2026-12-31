<?php
namespace App\Http\Controllers;
class ProductController extends Controller
{
    private function products()
{
        return [
[
    'id' => 1,
    'name' => 'سماعة بلوتوث',
    'price' => 80,
    'category' => 'سماعات',
    'description' => 'سماعة لاسلكية بصوت واضح'
],
[
    'id' => 2,
    'name' => 'شاحن سريع',
    'price' => 45,
    'category' => 'شواحن',
    'description' => 'شاحن سريع للجوال'
 ],
    [
    'id' => 3,
    'name' => 'غطاء جوال',
     'price' => 25,
    'category' => 'حماية',
    'description' => 'غطاء لحماية الجوال من الصدمات'
 ],
[
'id' => 4,
 'name' => 'باور بانك',
'price' => 120,
'category' => 'شواحن',
 'description' => 'بطارية متنقلة لشحن الجوال'
],
 [
'id' => 5,
 'name' => 'حماية شاشة',
  'price' => 15,
  'category' => 'حماية',
   'description' => 'زجاج لحماية شاشة الجوال'
  ]
        ];
}

    public function index()
    {
        $products = $this->products();

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        foreach ($this->products() as $product) {
            if ($product['id'] == $id) {
                return view('products.show', compact('product'));
            }
        }

        abort(404);
    }
    public function category($name)
{
    $products = [];
    foreach ($this->products() as $product) {
        if ($product['category'] == $name) {
            $products[] = $product;
        }
    }
    return view('products.index', compact('products'));
}
}