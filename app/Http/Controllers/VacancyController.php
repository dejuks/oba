<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $query = Vacancy::published();
        
        if ($request->has('department') && $request->department) {
            $query->where('department', $request->department);
        }
        
        if ($request->has('location') && $request->location) {
            $query->where('location', 'like', "%{$request->location}%");
        }
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        $vacancies = $query->latest('publish_date')->paginate(10);
        $departments = Vacancy::select('department')->distinct()->pluck('department');
        
        return view('vacancies.index', compact('vacancies', 'departments'));
    }

    public function show($slug)
    {
        $vacancy = Vacancy::where('slug', $slug)->firstOrFail();
        $vacancy->incrementViews();
        
        $relatedVacancies = Vacancy::published()
            ->where('department', $vacancy->department)
            ->where('id', '!=', $vacancy->id)
            ->take(3)
            ->get();
            
        return view('vacancies.show', compact('vacancy', 'relatedVacancies'));
    }
}