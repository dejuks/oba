<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Models\News;
use App\Models\Employee;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestVacancies = Vacancy::published()->latest()->take(5)->get();
        $latestNews = News::published()->latest('published_at')->take(4)->get();
        
        $totalEmployees = Employee::count();
        $maleEmployees = Employee::where('gender', 'male')->count();
        $femaleEmployees = Employee::where('gender', 'female')->count();
        
        return view('home', compact('latestVacancies', 'latestNews','totalEmployees', 'maleEmployees', 'femaleEmployees'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $vacancies = Vacancy::published()
            ->where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
            
        $news = News::published()
            ->where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->get();
            
    
            
        return view('search-results', compact('vacancies', 'news', 'bills', 'query'));
    }
}