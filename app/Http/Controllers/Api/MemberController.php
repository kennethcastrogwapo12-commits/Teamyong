<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    private function item(Member $member)
    {
        $data = $member->only([
            'id',
            'fullname',
            'position',
            'course',
            'bio',
            'facebook_url',
            'github_url',
            'linkedin_url'
        ]);

        $path = $member->photo_path;

        $data['photo_url'] = $path
            ? (str_starts_with($path, 'https://') ||
               str_starts_with($path, 'http://')
                ? $path
                : url('storage/' . $path))
            : null;

        return $data;
    }

    public function index()
    {
        $members = Member::orderBy('id')->get()
            ->map(fn($member) => $this->item($member));

        return response()->json($members);
    }

    public function show(Member $member)
    {
        return response()->json($this->item($member));
    }

    public function store(Request $request)
    {
        $member = Member::create($this->data($request));

        return response()->json($this->item($member), 201);
    }

    public function update(Request $request, Member $member)
    {
        $oldPhoto = $member->photo_path;
        $data = $this->data($request);

        $member->update($data);

        if (isset($data['photo_path'])) {
            $this->deletePhoto($oldPhoto);
        }

        return response()->json($this->item($member));
    }

    public function destroy(Member $member)
    {
        $photo = $member->photo_path;

        $member->delete();

        $this->deletePhoto($photo);

        return response()->noContent();
    }

    public function photo(Request $request, Member $member)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,webp|max:5120'
        ]);

        $oldPhoto = $member->photo_path;

        $member->update([
            'photo_path' => $request->file('photo')
                ->store('profiles', 'public')
        ]);

        $this->deletePhoto($oldPhoto);

        return response()->json($this->item($member));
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
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:5120'
        ]);

        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')
                ->store('profiles', 'public');
        }

        return $data;
    }

    private function deletePhoto($path)
    {
        if ($path && str_starts_with($path, 'profiles/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
