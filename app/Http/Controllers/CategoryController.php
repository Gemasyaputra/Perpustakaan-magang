<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GemaBooks;
use App\Models\GemaCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = GemaCategory::all();
        return view('category.category', compact('categories'));
    }

    public function show($id)
    {
        $category = GemaCategory::findOrFail($id);
        $books = $category->books()->latest()->paginate(6);
        return view('books.home', compact('books', 'category'));
    }
}
