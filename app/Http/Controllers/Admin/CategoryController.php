<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //  categoriesfunction
    public function store(Request $request){
        $category = Category::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
           'success' => true,
           'category' => $category
       ]);
    }

    public function destroy($id){

       $category = Category::findOrFail($id);
       $category->delete();

       return response()->json(['success' => true]);
    }
}
