<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreatePost;
use App\Models\Group;
use App\Models\Wing;
use App\Models\NewDepartment;

class CreatePostController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $posts = CreatePost::with(['group', 'wing', 'department'])->latest()->get();
        $groups = Group::all();
        $wings = Wing::where('is_active', true)->orderBy('name')->get();
        $departments = NewDepartment::where('is_active', true)->orderBy('name')->get();
        
        return view('dd_menu.create_post', compact('posts', 'groups', 'wings', 'departments'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'wing_id' => 'required|exists:wings,id',
            'department_id' => 'required|exists:new_departments,id',
            'user' => 'required|string',
            'description' => 'nullable|string',
        ]);

        CreatePost::create([
            'group_id' => $request->group_id,
            'wing_id' => $request->wing_id,
            'department_id' => $request->department_id,
            'user' => $request->user,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('create_post.index')->with('success', 'Post added successfully!');
    }

    public function update(Request $request, $id)
    {
        $post = CreatePost::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'wing_id' => 'required|exists:wings,id',
            'department_id' => 'required|exists:new_departments,id',
            'user' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $post->update([
            'group_id' => $request->group_id,
            'wing_id' => $request->wing_id,
            'department_id' => $request->department_id,
            'user' => $request->user,
            'description' => $request->description,
        ]);

        return response()->json(true);
    }

    public function destroy($id)
    {
        $post = CreatePost::findOrFail($id);
        $post->delete();
        return redirect()->route('create_post.index')->with('success', 'Post deleted successfully');
    }
}
