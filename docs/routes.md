# API Routes

### sanctum/csrf-cookie
- Method: GET|HEAD
- Action: Laravel\Sanctum\Http\Controllers\CsrfCookieController@show

### _ignition/health-check
- Method: GET|HEAD
- Action: Spatie\LaravelIgnition\Http\Controllers\HealthCheckController

### _ignition/execute-solution
- Method: POST
- Action: Spatie\LaravelIgnition\Http\Controllers\ExecuteSolutionController

### _ignition/update-config
- Method: POST
- Action: Spatie\LaravelIgnition\Http\Controllers\UpdateConfigController

### api/user
- Method: GET|HEAD
- Action: Closure

### login
- Method: GET|HEAD
- Action: App\Http\Controllers\AuthController@showLogin

### login
- Method: POST
- Action: App\Http\Controllers\AuthController@login

### signup
- Method: GET|HEAD
- Action: App\Http\Controllers\AuthController@showSignup

### signup
- Method: POST
- Action: App\Http\Controllers\AuthController@register

### logout
- Method: GET|HEAD
- Action: App\Http\Controllers\AuthController@logout

### /
- Method: GET|HEAD
- Action: Closure

### admin/dashboard
- Method: GET|HEAD
- Action: Closure

### student/dashboard
- Method: GET|HEAD
- Action: Closure

### student/internships
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@myInternships

### students/me/edit
- Method: GET|HEAD
- Action: App\Http\Controllers\StudentController@redirectToMyProfile

### student/internships/{id}/edit
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@editMyInternships
- Parameters: id

### student/internships/{id}
- Method: PUT
- Action: App\Http\Controllers\InternshipController@updateMyInternships
- Parameters: id

### home
- Method: GET|HEAD
- Action: Closure

### contact
- Method: GET|HEAD
- Action: Closure

### students
- Method: GET|HEAD
- Action: App\Http\Controllers\StudentController@index

### students/addnewstudents
- Method: GET|HEAD
- Action: App\Http\Controllers\StudentController@create

### students
- Method: POST
- Action: App\Http\Controllers\StudentController@store

### students/{id}/editstudents
- Method: GET|HEAD
- Action: App\Http\Controllers\StudentController@edit
- Parameters: id

### students/{id}
- Method: PUT
- Action: App\Http\Controllers\StudentController@update
- Parameters: id

### students/{id}
- Method: DELETE
- Action: App\Http\Controllers\StudentController@destroy
- Parameters: id

### students/searchstudents
- Method: GET|HEAD
- Action: App\Http\Controllers\StudentController@search

### companies
- Method: GET|HEAD
- Action: App\Http\Controllers\CompanyController@index

### companies/addnewcompanies
- Method: GET|HEAD
- Action: App\Http\Controllers\CompanyController@create

### companies
- Method: POST
- Action: App\Http\Controllers\CompanyController@store

### companies/{id}/editcompanies
- Method: GET|HEAD
- Action: App\Http\Controllers\CompanyController@edit
- Parameters: id

### companies/{id}
- Method: PUT
- Action: App\Http\Controllers\CompanyController@update
- Parameters: id

### companies/{id}
- Method: DELETE
- Action: App\Http\Controllers\CompanyController@destroy
- Parameters: id

### companies/searchcompanies
- Method: GET|HEAD
- Action: App\Http\Controllers\CompanyController@search

### internships
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@index

### internships/addnewinternships
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@create

### internships
- Method: POST
- Action: App\Http\Controllers\InternshipController@store

### internships/{id}/editinternships
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@edit
- Parameters: id

### internships/{id}
- Method: PUT
- Action: App\Http\Controllers\InternshipController@update
- Parameters: id

### internships/{id}
- Method: DELETE
- Action: App\Http\Controllers\InternshipController@destroy
- Parameters: id

### internships/searchinternships
- Method: GET|HEAD
- Action: App\Http\Controllers\InternshipController@search

