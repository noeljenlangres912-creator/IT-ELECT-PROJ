<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;

class AdminDoctorCategoriesController extends Controller
{
    private function checkAdmin()
    {
        if (session('admin_logged_in') !== true) {
            return redirect()->route('admin.admin-login');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $admin = DB::table('admins')->where('id', session('admin_id'))->first();

        $categories = DB::table('doctor_categories')
            ->orderBy('category_name')
            ->get();

        return view('admin.manage-doctor-categories', compact('admin', 'categories'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validator = Validator::make($request->all(), [
            'category_name' => ['required', 'string', 'max:255', 'unique:doctor_categories,category_name'],
            'description' => ['nullable', 'string'],
        ], [
            'category_name.required' => 'Category name is required',
            'category_name.unique' => 'Category name already exists',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::table('doctor_categories')->insert([
            'category_name' => trim($request->category_name),
            'description' => $request->description ? trim($request->description) : null,
        ]);

        return redirect()->route('admin.doctor-categories.index')
            ->with('success', 'Category added successfully!');
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validator = Validator::make($request->all(), [
            'category_name' => ['required', 'string', 'max:255', 'unique:doctor_categories,category_name,' . $id],
            'description' => ['nullable', 'string'],
        ], [
            'category_name.required' => 'Category name is required',
            'category_name.unique' => 'Category name already exists',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $updated = DB::table('doctor_categories')->where('id', $id)->update([
            'category_name' => trim($request->category_name),
            'description' => $request->description ? trim($request->description) : null,
        ]);

        if (!$updated && !DB::table('doctor_categories')->where('id', $id)->exists()) {
            return back()->with('error', 'Category not found.');
        }

        return redirect()->route('admin.doctor-categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $category = DB::table('doctor_categories')->where('id', $id)->first();

        if (!$category) {
            return back()->with('error', 'Category not found.');
        }

        $count = DB::table('doctors')->where('category_id', $id)->count();

        if ($count > 0) {
            return back()->with('error', "Cannot delete category. It is being used by {$count} doctor(s).");
        }

        DB::table('doctor_categories')->where('id', $id)->delete();

        return redirect()->route('admin.doctor-categories.index')
            ->with('success', 'Category deleted successfully!');
    }

    public function toggleStatus($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $category = DB::table('doctor_categories')->where('id', $id)->first();

        if (!$category) {
            return back()->with('error', 'Category not found.');
        }

        $newStatus = $category->is_active ? 0 : 1;

        DB::table('doctor_categories')->where('id', $id)->update([
            'is_active' => $newStatus,
        ]);

        return redirect()->route('admin.doctor-categories.index')
            ->with('success', 'Category status updated successfully!');
    }
}
