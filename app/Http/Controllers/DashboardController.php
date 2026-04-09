<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vacancy;
use App\Models\Bill;
use App\Models\News;
use App\Models\Employee;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalVacancies = Vacancy::count();
        $publishedVacancies = Vacancy::where('status', 'published')->count();
     
        $totalNews = News::count();
        $totalEmployees = Employee::count();
        
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();
            
        $recentVacancies = Vacancy::with('creator')
            ->latest()
            ->take(5)
            ->get();
            
        $stats = [
            'users' => $totalUsers,
            'vacancies' => $totalVacancies,
            'published_vacancies' => $publishedVacancies,
            'news' => $totalNews,
            'employees' => $totalEmployees,
        ];
        
        return view('admin.dashboard', compact('stats', 'recentActivities', 'recentVacancies'));
    }
}