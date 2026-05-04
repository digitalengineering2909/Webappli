<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostGrouping;
use App\Models\PostGroupingMember;
use App\Models\CreatePost;
use App\Models\Assignment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostGroupingController extends Controller
{
    /**
     * Display all post groupings.
     */
    public function index()
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $groupings = PostGrouping::with(['activeMembers.post.wing', 'activeMembers.post.department', 'creator'])
            ->withCount('activeMembers')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get all posts for the "Add Posts to Grouping" functionality
        $allPosts = CreatePost::with(['wing', 'department', 'group'])
            ->orderBy('user', 'asc')
            ->get();

        // For each grouping, get the active post IDs (for showing checked posts in Add Posts modal)
        foreach ($groupings as $grouping) {
            $grouping->active_post_ids = $grouping->activeMembers->pluck('post_id')->toArray();
        }

        return view('dd_menu.post_grouping.index', compact('groupings', 'allPosts'));
    }

    /**
     * Store a new post grouping.
     */
    public function store(Request $request)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:post_groupings,name',
            'description' => 'nullable|string',
            'post_ids' => 'required|array|min:2',
            'post_ids.*' => 'exists:user_post,id',
        ], [
            'post_ids.min' => 'Please select at least 2 posts to create a grouping.',
            'name.unique' => 'A grouping with this name already exists.',
        ]);

        DB::beginTransaction();

        try {
            // Create the grouping
            $grouping = PostGrouping::create([
                'name' => $request->name,
                'description' => $request->description,
                'is_active' => 1,
                'created_by' => Auth::id(),
            ]);

            // Add selected posts to the grouping
            foreach ($request->post_ids as $postId) {
                PostGroupingMember::create([
                    'grouping_id' => $grouping->id,
                    'grouping_name' => $grouping->name, // Store grouping name for history
                    'post_id' => $postId,
                    'added_by' => Auth::id(),
                    'added_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('post-grouping.index')
                ->with('success', 'Post grouping created successfully with ' . count($request->post_ids) . ' posts!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to create grouping: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update a post grouping.
     */
    public function update(Request $request, $id)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $grouping = PostGrouping::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:post_groupings,name,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $oldName = $grouping->name;
        $newName = $request->name;

        $grouping->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->is_active,
        ]);

        // If name changed, update grouping_name in members table for future history records
        if ($oldName !== $newName) {
            PostGroupingMember::where('grouping_id', $id)
                ->whereNull('removed_at') // Only update active members
                ->update(['grouping_name' => $newName]);
        }

        return redirect()->route('post-grouping.index')
            ->with('success', 'Grouping updated successfully!');
    }

    /**
     * Add posts to an existing grouping.
     */
    public function addPosts(Request $request, $id)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $grouping = PostGrouping::findOrFail($id);

        $request->validate([
            'post_ids' => 'nullable|array',
            'post_ids.*' => 'exists:user_post,id',
        ]);

        // If no posts selected (or all were already in grouping and disabled)
        if (!$request->post_ids || count($request->post_ids) == 0) {
            return redirect()->route('post-grouping.index')
                ->with('info', 'No new posts selected to add.');
        }

        DB::beginTransaction();

        try {
            $addedCount = 0;
            $alreadyExist = [];

            foreach ($request->post_ids as $postId) {
                // Check if post is already in grouping (active)
                $existing = PostGroupingMember::where('grouping_id', $id)
                    ->where('post_id', $postId)
                    ->whereNull('removed_at')
                    ->first();

                if ($existing) {
                    $post = CreatePost::find($postId);
                    $alreadyExist[] = $post->user ?? "Post ID: $postId";
                    continue;
                }

                // Add the post
                PostGroupingMember::create([
                    'grouping_id' => $id,
                    'grouping_name' => $grouping->name, // Store grouping name for history
                    'post_id' => $postId,
                    'added_by' => Auth::id(),
                    'added_at' => now(),
                ]);

                $addedCount++;
            }

            DB::commit();

            if ($addedCount > 0) {
                $message = "$addedCount post(s) added to grouping successfully!";
                if (count($alreadyExist) > 0) {
                    $message .= ' (Skipped already added: ' . implode(', ', $alreadyExist) . ')';
                }
                return redirect()->route('post-grouping.index')
                    ->with('success', $message);
            } else {
                return redirect()->route('post-grouping.index')
                    ->with('info', 'All selected posts are already in this grouping.');
            }

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to add posts: ' . $e->getMessage());
        }
    }

    /**
     * Remove a post from a grouping.
     */
    public function removePost(Request $request, $groupingId, $postId)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $request->validate([
            'removal_reason' => 'nullable|string|max:500',
        ]);

        $member = PostGroupingMember::where('grouping_id', $groupingId)
            ->where('post_id', $postId)
            ->whereNull('removed_at')
            ->first();

        if (!$member) {
            return redirect()->back()->with('error', 'Post not found in this grouping.');
        }

        // Remove the post (soft remove - mark as removed)
        $member->update([
            'removed_at' => now(),
            'removed_by' => Auth::id(),
            'removal_reason' => $request->removal_reason,
        ]);

        return redirect()->route('post-grouping.index')
            ->with('success', 'Post removed from grouping successfully!');
    }

    /**
     * Delete a grouping permanently.
     */
    public function destroy($id)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        DB::beginTransaction();

        try {
            $grouping = PostGrouping::findOrFail($id);

            // Mark all active members as removed before deleting
            PostGroupingMember::where('grouping_id', $id)
                ->whereNull('removed_at')
                ->update([
                    'removed_at' => now(),
                    'removed_by' => Auth::id(),
                    'removal_reason' => 'Grouping deleted',
                ]);

            // Delete the grouping (this will cascade delete members due to foreign key)
            $grouping->delete();

            DB::commit();

            return redirect()->route('post-grouping.index')
                ->with('success', 'Grouping deleted successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to delete grouping: ' . $e->getMessage());
        }
    }

    /**
     * Show grouping details.
     */
    public function show($id)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $grouping = PostGrouping::with([
            'activeMembers.post.wing',
            'activeMembers.post.department',
            'activeMembers.post.group',
            'activeMembers.addedBy',
            'creator'
        ])->findOrFail($id);

        // Get current employees holding these posts
        $postIds = $grouping->getActivePostIds();
        $currentEmployees = Assignment::with(['employee.employee', 'post'])
            ->whereIn('post_id', $postIds)
            ->whereNull('unassigned_at')
            ->get();

        // Get all posts not in this grouping (for adding)
        $availablePosts = CreatePost::with(['wing', 'department', 'group'])
            ->whereNotIn('id', $postIds)
            ->orderBy('user', 'asc')
            ->get();

        return view('dd_menu.post_grouping.show', compact('grouping', 'currentEmployees', 'availablePosts'));
    }

    /**
     * Show history for all groupings or a specific grouping.
     */
    public function history(Request $request, $groupingId = null)
    {
        // Check if user has permission
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access this page.');
        }

        $query = PostGroupingMember::with([
            'grouping',
            'post.wing',
            'post.department',
            'post.group',
            'addedBy',
            'removedBy'
        ])->whereNotNull('removed_at');

        // Filter by specific grouping if provided
        if ($groupingId) {
            $query->where('grouping_id', $groupingId);
            $grouping = PostGrouping::findOrFail($groupingId);
        } else {
            $grouping = null;
        }

        // Apply filters
        if ($request->get('grouping_id')) {
            $query->where('grouping_id', $request->get('grouping_id'));
        }

        if ($request->get('post_id')) {
            $query->where('post_id', $request->get('post_id'));
        }

        if ($request->get('date_from')) {
            $query->whereDate('removed_at', '>=', $request->get('date_from'));
        }

        if ($request->get('date_to')) {
            $query->whereDate('removed_at', '<=', $request->get('date_to'));
        }

        $history = $query->orderBy('removed_at', 'desc')->paginate(50);

        // Get filter options
        $groupings = PostGrouping::all();
        $posts = CreatePost::all();

        return view('dd_menu.post_grouping.history', compact('history', 'groupings', 'posts', 'grouping'));
    }
}

