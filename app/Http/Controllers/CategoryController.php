<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($id) 
    {
        $category = Category::findOrFail($id);
        return view('categories.show', compact('category'));
    }

    public function edit($id)  
    {
        $category = Category::findOrFail($id);
        $mainCategories = Category::whereNull('parent_id')->get();
        return view('categories.edit', compact('category', 'mainCategories'));
    }

    public function update(CategoryRequest $request, $id) 
    {
        $category = Category::findOrFail($id);
    
    }

    public function destroy($id)  
    {
        $category = Category::findOrFail($id);
        
    }
}