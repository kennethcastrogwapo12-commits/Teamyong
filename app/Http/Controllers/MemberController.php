<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $members = Member::query()
            ->when($q, fn($query) =>
                $query->where('fullname', 'like', '%' . $q . '%'))
            ->orderBy('id')
            ->get();

        return view('members.index', compact('members', 'q'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        Member::create($this->data($request));

        return redirect()->route('dashboard')
            ->with('success', 'Member added successfully.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $oldPhoto = $member->photo_path;
        $data = $this->data($request);

        $member->update($data);

        if (isset($data['photo_path']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $photo = $member->photo_path;

        $member->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return back()
            ->with('success', 'Member deleted successfully.');
    }

    private function data(Request $request)
    {
        $data = $request->validate([
            'fullname' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string|max:2000',
            'facebook_url' => 'nullable|url:http,https|max:2048',
            'github_url' => 'nullable|url:http,https|max:2048',
            'linkedin_url' => 'nullable|url:http,https|max:2048',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:5120',
        ]);

        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')
                ->store('profiles', 'public');
        }

        return $data;
    }
}
