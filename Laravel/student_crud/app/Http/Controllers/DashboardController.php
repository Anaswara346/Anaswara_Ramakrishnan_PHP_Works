<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();

        $totalCourses = Student::distinct('course')->count('course');

        $recentStudents = Student::latest()->take(5)->get();
        
        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'recentStudents',
        ));
    }
}
