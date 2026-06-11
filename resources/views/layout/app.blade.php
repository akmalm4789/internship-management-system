<!DOCTYPE html>
<html>
    <head>
        <title>Internship</title>
        <link rel="stylesheet" href="{{asset('css/style.css') }}">
    </head>
    <body>
        <nav>
            @if(session()->has('user'))
            <a href="{{ url('/home') }}">Home</a>

            @if(session('user')->role === 'admin')
                <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
                <a href="{{ url('/students') }}">Students</a>
                <a href="{{ url('/companies') }}">Companies</a>
                <a href="{{ url('/internships') }}">Internships</a>
                <a href="{{ route('students.searchstudents') }}">Search Students</a>
                <a href="{{ route('companies.searchcompanies') }}">Search Companies</a>
                <a href="{{ route('internships.searchinternships') }}">Search Internships</a>
            @elseif(session('user')->role === 'student')
                <a href="{{ url('/student/dashboard') }}">Dashboard</a>
                <a href="{{ url('/internships/addnewinternships') }}">Add Internship</a>
                <a href="{{ url('/student/internships') }}">My Internships</a>
                <a href="{{ url('/students/me/edit') }}">Edit My Profile</a>

            @endif

            <a href="{{ url('/logout') }}" class="logout-link">Logout</a>
        @else
            <a href="{{ url('/login') }}">Login</a>
            <a href="{{ url('/signup') }}">Sign Up</a>
        @endif
        </nav>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div style="color:red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="content">
            @yield('content')
        </div>

         <footer style="margin-top: 40px; padding: 20px; background-color:white ; text-align: center; border-top: 1px solid gray;">
            <p>Megah Holding@2025 Internship Management System</p>
            <p><a href="{{ url('/contact') }}">Contact Us</a></p>
        </footer>
    </body>
</html>