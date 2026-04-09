<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VacancyController extends Controller
{
    public function index()
    {
        $vacancies = Vacancy::with('creator')->latest()->paginate(15);
        return view('admin.vacancies.index', compact('vacancies'));
    }

    public function create()
    {
        return view('admin.vacancies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|in:full_time,part_time,contract,internship',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'application_url' => 'nullable|url',
            'publish_date' => 'required|date',
            'expiry_date' => 'required|date|after:publish_date',
            'status' => 'required|in:draft,published,expired,closed',
        ]);
        
        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['created_by'] = $request->user()->id();
        
        $vacancy = Vacancy::create($validated);
        
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'created',
            'target_type' => 'vacancy',
            'target_id' => $vacancy->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        
        return redirect()->route('admin.vacancies.index')
            ->with('success', 'Vacancy created successfully');
    }

    public function edit(Vacancy $vacancy)
    {
        return view('admin.vacancies.edit', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|in:full_time,part_time,contract,internship',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'application_url' => 'nullable|url',
            'publish_date' => 'required|date',
            'expiry_date' => 'required|date|after:publish_date',
            'status' => 'required|in:draft,published,expired,closed',
        ]);
        
        $vacancy->update($validated);
        
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'updated',
            'target_type' => 'vacancy',
            'target_id' => $vacancy->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
        
        return redirect()->route('admin.vacancies.index')
            ->with('success', 'Vacancy updated successfully');
    }

    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();
        
        return redirect()->route('admin.vacancies.index')
            ->with('success', 'Vacancy deleted successfully');
    }
}