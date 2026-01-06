<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\AuditLog;
use App\Enums\ActionType;
use Illuminate\Support\Facades\Auth;

class CategoriesController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Auth $auth)
    {
        request()->validate([
            'name' => 'required',
        ]);

        $category = Category::create([
            'name' => request('name'),
        ]);

        /*AuditLog::create([
            'entity' => Category::class,
            'action_type' => ActionType::CREATE,
            'affected_id' => $category->id,
        ]);*/

        return redirect('/categories');
    }

    public function show(Category $category)
    {
        return view('categories.show', [
            'category' => $category
        ]);
    }

    public function edit(Category $category)
    {
        return view('categories.edit', [
            'category' => $category
        ]);
    }

    public function update(Category $category)
    {
        request()->validate([
            'name' => 'required',
        ]);

        $category->update([
            'name' => request('name'),
        ]);

        /*AuditLog::create([
            'entity' => Category::class,
            'action_type' => ActionType::UPDATE,
            'affected_id' => $category->id
        ]);*/

        return redirect('/categories');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        /*AuditLog::create([
            'entity' => Category::class,
            'action_type' => ActionType::DELETE,
            'affected_id' => $category->id
        ]);*/

        return redirect('/categories');
    }
}
