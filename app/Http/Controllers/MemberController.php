<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{

    // Display all the members
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->has('search')) {
            $query->where('last_name', 'like', "%{$request->search}%");
        }

        $members = $query->latest()->paginate(10);

        return view('members.index', compact('members'));
    }

    // Show create form
    public function create()
    {
        $ds_divisions = ['Colombo 1', 'Colombo 2', 'Colombo 3'];
        return view('members.create', compact('ds_divisions'));
    }

    // Store new member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'summery' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'ds_division' => 'nullable|string|max:255',
    ]);

        // Append 'ACURA' to the last name if 'ACCURA' is pesent in the summary
        if (isset($validated['summery']) && str_contains($validated['summery'], 'ACCURA')) {
            $validated['last_name'] .= ' ACCURA';
        }

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Member added successfully!');
    }

    // Show edit member form
    public function edit(Member $member)
    {
        $ds_divisions = ['Colombo 1', 'Colombo 2', 'Colombo 3'];
        return view('members.edit', compact('member', 'ds_divisions'));
    }

    // Update 
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'summery' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'ds_division' => 'nullable|string|max:255',
        ]);

        if (isset($validated['summery']) && str_contains($validated['summery'], 'ACCURA')) {
            $validated['last_name'] .= ' ACCURA';
        }

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    // Delete
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully!');
    }
}
