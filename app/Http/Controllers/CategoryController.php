<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('activities')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:categories,name'],
            'color' => ['required', 'string', 'max:7'],
        ], [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.unique' => 'Esta categoria já existe.',
            'color.required' => 'Tens de escolher uma cor.',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('sucesso', 'Categoria criada com sucesso!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('sucesso', 'Categoria eliminada!');
    }
}