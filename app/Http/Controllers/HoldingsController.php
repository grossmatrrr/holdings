<?php

namespace App\Http\Controllers;

use App\Models\Holdings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class HoldingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();   // get the authenticated user
        $fetch = $user->holdings;   // get the specific holding associated with the authenticated user
        return view('crud.cread', compact('fetch', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();   // get the authenticated user

        $validate = $request->validate([
            'address' => 'required|string',
            'website' => 'required|string',
            'tel' => 'required|string',
            'bio' => 'required|string',
        ]);

        Holdings::insert([
            'user_id' => $user->id,
            'name' => $user->name,
            'address' => $validate['address'],
            'website' => $validate['website'],
            'email' => $user->email,
            'phone' => $validate['tel'],
            'bio' => $validate['bio'],
        ]);
        return Redirect::route('cread');
    }

    /**
     * Display the specified resource.
     */
    public function show(Holdings $holdings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $fetch = Holdings::findOrFail($id);
        return view('crud.edit', compact('fetch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'website' => 'required|url',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'tel' => 'required|string',
            'bio' => 'required|string',
        ]);

        // Only allow the signed-in user to edit their own holding.
        //Holdings = $user->holdings->findOrFail($id);

        Holdings::where('id', $id)->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'website' => $validated['website'],
            'email' => $validated['email'],
            'phone' => $validated['tel'],
            'bio' => $validated['bio'],
        ]);

        Auth::user()->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return Redirect::route('cread');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        Holdings::findOrFail($id)->delete();    // Delete the holding with the specified ID
        return Redirect::route('cread'); // Redirect back to the create page after deletion
    }
}
