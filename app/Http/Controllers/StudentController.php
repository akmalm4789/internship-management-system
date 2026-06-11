<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{   //View data
    public function index()
    {
        if (!session()->has('user') || session('user')->role !== 'admin') {
            return redirect('/login')->with('error', 'Access denied.');
        }

        $students = Student::all();
        return view('students', ['students' => $students]);
    }

    //View add form
    public function create()
    {
        if (!session()->has('user') || session('user')->role !== 'student') {
            return redirect('/login');
        }

        return view('students.addnewstudents');
    }

    //Store add form data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required',
            'student_email' => 'required|email|unique:students,student_email',
            'student_course' => 'required',
            'session' => 'required|integer',
        ]);

        \App\Models\Student::create($validated);

        return redirect('/student/dashboard')->with('success', 'Student profile saved.');
    }

    //View edit form
    public function edit($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return redirect('/students')->with('error', 'Student not found.');
        }

        if (session('user')->role === 'student' && session('user')->email !== $student->student_email) {
            return redirect('/student/dashboard')->with('error', 'Access denied.');
        }

        return view('students.editstudents', ['student' => $student]);
    }

    //Add new updated data from edit form
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return redirect('/students')->with('error', 'Student not found.');
        }

        if (session('user')->role === 'student' && session('user')->email !== $student->student_email) {
            return redirect('/student/dashboard')->with('error', 'Access denied.');
        }

        $validated = $request->validate([
            'student_name' => 'required',
            'student_email' => 'required|email|unique:students,student_email,' . $id . ',studentid',
            'student_course' => 'required',
            'session' => 'required|integer',
        ]);

        $student->update($validated);

        if (session('user')->role === 'admin') {
            return redirect('/students')->with('success', 'Student updated successfully!');
        } else {
            return redirect('/student/dashboard')->with('success', 'Profile updated successfully!');
        }
    }
    
    //Delete data
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return redirect('/students')->with('error', 'Student not found.');
        }

        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
    
    //Search data
    public function search(Request $request)
    {
        $students = [];

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;

            $students = Student::where('student_name', 'like', "%{$search}%")
                ->orWhere('student_email', 'like', "%{$search}%")
                ->orWhere('student_course', 'like', "%{$search}%")
                ->orWhere('session', 'like', "%{$search}%")
                ->get();
        }

        return view('students.searchstudents', [
            'students' => $students,
            'search' => $request->search
        ]);
    }

    //User profile
    public function redirectToMyProfile()
    {
        if (!session()->has('user') || session('user')->role !== 'student') {
            return redirect('/login');
        }

        $student = Student::where('student_email', session('user')->email)->first();

        if (!$student) {
            return redirect('/students/addnewstudents')->with('error', 'Please complete your profile first.');
        }

        return redirect('/students/' . $student->studentid . '/editstudents');
    }

}
