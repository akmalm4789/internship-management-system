<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Internship;
use App\Models\Student;
use App\Models\Company;
use App\Models\ApplicationStatus;

class InternshipController extends Controller
{
    public function index() {
        $internships = Internship::with(['student', 'company', 'status'])->get();
        return view('internships', [
            'internships' => $internships
        ]);
    }

    public function create()
    {
        if (!session()->has('user') || session('user')->role !== 'student') {
            return redirect('/login');
        }

        $student = \App\Models\Student::where('student_email', session('user')->email)->first();

        if (!$student) {
            return redirect('/students/addnewstudents')
                ->with('error', 'Please complete your student profile first.');
        }

        $companies = \App\Models\Company::all();

        $pendingStatus = ApplicationStatus::where('status_name', 'Pending')->first();

        if (!$pendingStatus) {
            return redirect('/student/dashboard')->with('error', '"Pending" status not found. Please contact admin.');
        }

        return view('internships.addnewinternships', [
            'student_id' => $student->studentid,
            'companies' => $companies,
            'pendingStatusId' => $pendingStatus?->statusid,
        ]);
    }


    public function store(Request $request) {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,studentid',
            'company_id' => 'required|exists:companies,companyid',
            'status_id' => 'required|exists:application_statuses,statusid',
            'expected_salary' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);


        Internship::create($validated);
        return redirect('/internships')->with('success', 'Internship record added successfully!');
    }

    public function edit($id)
    {
        $internship = Internship::find($id);

        if (!$internship) {
            return redirect('/student/internships')->with('error', 'Internship not found.');
        }

        if (session('user')->role === 'student') {
            $student = Student::where('student_email', session('user')->email)->first();
            if ($internship->student_id !== $student->studentid) {
                return redirect('/student/internships')->with('error', 'Access denied.');
            }
        }

        $students = Student::all();
        $companies = Company::all();
        $statuses = ApplicationStatus::all();

        return view('internships.editinternships', [
            'internship' => $internship,
            'students' => $students,
            'companies' => $companies,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,studentid',
            'company_id' => 'required|exists:companies,companyid',
            'status_id' => 'required|exists:application_statuses,statusid',
            'expected_salary' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);


        $internship = Internship::find($id);

        if (!$internship) {
            return redirect('/internships')->with('error', 'Internship not found.');
        }

        $internship->update($validated);

        return redirect('/internships')->with('success', 'Internship updated successfully!');
    }

    public function destroy($id)
    {
        $internship = Internship::find($id);

        if (!$internship) {
            return redirect('/internships')->with('error', 'Internship not found.');
        }

        if (!session()->has('user') || session('user')->role !== 'admin') {
            return redirect('/login')->with('error', 'Access denied.');
        }

        $internship->delete();

        return redirect('/internships')->with('success', 'Internship deleted successfully!');
    }

    public function search(Request $request) {
        $internships = [];

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;

            $internships = Internship::whereHas('student', function ($q) use ($search) {
                    $q->where('student_name', 'like', "%{$search}%")
                      ->orWhere('student_email', 'like', "%{$search}%")
                      ->orWhere('student_course', 'like', "%{$search}%");
                })
                ->orWhereHas('company', function ($q) use ($search) {
                    $q->where('company_name', 'like', "%{$search}%")
                      ->orWhere('industry', 'like', "%{$search}%");
                })
                ->orWhere('expected_salary', 'like', "%{$search}%")
                ->get();
        }

        return view('internships.searchinternships', [
            'internships' => $internships,
            'search' => $request->search
        ]);
    }

    public function myInternships()
    {
        if (!session()->has('user') || session('user')->role !== 'student') {
            return redirect('/login');
        }

        $student = \App\Models\Student::where('student_email', session('user')->email)->first();

        if (!$student) {
            return redirect('/students/addnewstudents')->with('error', 'Complete your profile first.');
        }

        $internships = \App\Models\Internship::where('student_id', $student->studentid)
                        ->with(['company', 'status'])
                        ->get();

        return view('students.myinternships', [
            'internships' => $internships
        ]);
    }

    public function editMyInternships($id)
    {
        if (!session()->has('user') || session('user')->role !== 'student') {
            return redirect('/login');
        }

        $internship = Internship::find($id);
        if (!$internship) {
            return redirect('/student/internships')->with('error', 'Internship not found.');
        }

        $student = Student::where('student_email', session('user')->email)->first();
        if ($internship->student_id !== $student->studentid) {
            return redirect('/student/internships')->with('error', 'Access denied.');
        }

        $companies = Company::all();
        return view('students.editmyinternships', [
            'internship' => $internship,
            'companies' => $companies,
        ]);
    }

    public function updateMyInternships(Request $request, $id)
    {
        $internship = Internship::find($id);
        if (!$internship) {
            return redirect('/student/internships')->with('error', 'Internship not found.');
        }

        $student = Student::where('student_email', session('user')->email)->first();
        if ($internship->student_id !== $student->studentid) {
            return redirect('/student/internships')->with('error', 'Access denied.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,companyid',
            'expected_salary' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $internship->update($validated);

        return redirect('/student/internships')->with('success', 'Internship updated successfully!');
    }

}
