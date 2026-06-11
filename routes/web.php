<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InternshipController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'showSignup']);
Route::post('/signup', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Redirect to dashboard based on role
Route::get('/', function () {
    if (session()->has('user')) {
        return redirect(session('user')->role === 'admin'
            ? '/admin/dashboard'
            : '/student/dashboard');
    }
    return redirect('/login');
});

// Admin dashboard
Route::get('/admin/dashboard', function () {
    if (!session()->has('user') || session('user')->role !== 'admin') {
        return redirect('/login')->with('error', 'Access denied.');
    }
    return view('admins.adminsdashboard');
});

//Student dashboard
Route::get('/student/dashboard', function () {
    if (!session()->has('user') || session('user')->role !== 'student') {
        return redirect('/login')->with('error', 'Access denied.');
    }
    return view('students.studentsdashboard');
});

//Student spesific
Route::get('/student/internships', [InternshipController::class, 'myInternships']);
Route::get('/students/me/edit', [StudentController::class, 'redirectToMyProfile']);
Route::get('/student/internships/{id}/edit', [InternshipController::class, 'editMyInternships']);
Route::put('/student/internships/{id}', [InternshipController::class, 'updateMyInternships']);

// Public page(login)
Route::get('/home', function () {
    if (!session()->has('user')) return redirect('/login');
    return view('home');
});
Route::get('/contact', function () {
    if (!session()->has('user')) return redirect('/login');
    return view('contact');
});

//  Students (admin jer)
Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/addnewstudents', [StudentController::class, 'create']);
Route::post('/students', [StudentController::class, 'store']);
Route::get('/students/{id}/editstudents', [StudentController::class, 'edit']);
Route::put('/students/{id}', [StudentController::class, 'update']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
Route::get('/students/searchstudents', [StudentController::class, 'search'])->name('students.searchstudents');

//Companies (admin jer)
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/addnewcompanies', [CompanyController::class, 'create']);
Route::post('/companies', [CompanyController::class, 'store']);
Route::get('/companies/{id}/editcompanies', [CompanyController::class, 'edit']);
Route::put('/companies/{id}', [CompanyController::class, 'update']);
Route::delete('/companies/{id}', [CompanyController::class, 'destroy']);
Route::get('/companies/searchcompanies', [CompanyController::class, 'search'])->name('companies.searchcompanies');

//Internships (admin ngan student)
Route::get('/internships', [InternshipController::class, 'index']);
Route::get('/internships/addnewinternships', [InternshipController::class, 'create']);
Route::post('/internships', [InternshipController::class, 'store']);
Route::get('/internships/{id}/editinternships', [InternshipController::class, 'edit']);
Route::put('/internships/{id}', [InternshipController::class, 'update']);
Route::delete('/internships/{id}', [InternshipController::class, 'destroy']);
Route::get('/internships/searchinternships', [InternshipController::class, 'search'])->name('internships.searchinternships');
