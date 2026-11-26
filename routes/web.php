<?php

/**
 * Web Routes
 *
 * All application URLs are defined here.
 */

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');

$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@storeRegister');

$router->get('/logout', 'AuthController@logout');

$router->get('/forgot-password', 'AuthController@forgotPassword');


/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

$router->get('/', 'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');


/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

$router->get('/clients', 'ClientController@index');
$router->get('/clients/create', 'ClientController@create');
$router->post('/clients/store', 'ClientController@store');

$router->get('/clients/view', 'ClientController@show');

$router->get('/clients/edit', 'ClientController@edit');
$router->post('/clients/update', 'ClientController@update');

$router->get('/clients/delete', 'ClientController@delete');
$router->post('/clients/delete', 'ClientController@delete');


/*
|--------------------------------------------------------------------------
| Project Routes
|--------------------------------------------------------------------------
*/

$router->get('/projects', 'ProjectController@index');
$router->get('/projects/create', 'ProjectController@create');
$router->post('/projects/store', 'ProjectController@store');

$router->get('/projects/view', 'ProjectController@show');

$router->get('/projects/edit', 'ProjectController@edit');
$router->post('/projects/update', 'ProjectController@update');

$router->get('/projects/delete', 'ProjectController@delete');
$router->post('/projects/delete', 'ProjectController@delete');


/*
|--------------------------------------------------------------------------
| Project People Routes
|--------------------------------------------------------------------------
*/

$router->get('/project-people', 'ProjectPeopleController@index');
$router->get('/project-people/assign', 'ProjectPeopleController@assign');
$router->post('/project-people/store', 'ProjectPeopleController@store');

$router->get('/project-people/delete', 'ProjectPeopleController@delete');
$router->post('/project-people/delete', 'ProjectPeopleController@delete');


/*
|--------------------------------------------------------------------------
| Module Routes
|--------------------------------------------------------------------------
*/

$router->get('/modules', 'ModuleController@index');
$router->get('/modules/create', 'ModuleController@create');
$router->post('/modules/store', 'ModuleController@store');

$router->get('/modules/view', 'ModuleController@show');

$router->get('/modules/edit', 'ModuleController@edit');
$router->post('/modules/update', 'ModuleController@update');

$router->get('/modules/delete', 'ModuleController@delete');
$router->post('/modules/delete', 'ModuleController@delete');


/*
|--------------------------------------------------------------------------
| Module Assignment Routes
|--------------------------------------------------------------------------
*/

$router->get('/module-assignments', 'ModuleAssignmentController@index');
$router->post('/module-assignments/store', 'ModuleAssignmentController@store');

$router->get('/module-assignments/delete', 'ModuleAssignmentController@delete');
$router->post('/module-assignments/delete', 'ModuleAssignmentController@delete');


/*
|--------------------------------------------------------------------------
| Task Routes
|--------------------------------------------------------------------------
*/

$router->get('/tasks', 'TaskController@index');
$router->get('/tasks/create', 'TaskController@create');
$router->post('/tasks/store', 'TaskController@store');

$router->get('/tasks/view', 'TaskController@show');

$router->get('/tasks/edit', 'TaskController@edit');
$router->post('/tasks/update', 'TaskController@update');

$router->get('/tasks/delete', 'TaskController@delete');
$router->post('/tasks/delete', 'TaskController@delete');


/*
|--------------------------------------------------------------------------
| Daily Work Report Routes
|--------------------------------------------------------------------------
*/

$router->get('/daily-work-reports', 'DailyWorkReportController@index');
$router->get('/daily-work-reports/sheet', 'DailyWorkReportController@sheet');
$router->get('/work-sheet', 'DailyWorkReportController@sheet');
$router->get('/daily-work-reports/create', 'DailyWorkReportController@create');
$router->post('/daily-work-reports/store', 'DailyWorkReportController@store');

$router->get('/daily-work-reports/view', 'DailyWorkReportController@show');
$router->get('/daily-work-reports/delete', 'DailyWorkReportController@delete');
$router->post('/daily-work-reports/delete', 'DailyWorkReportController@delete');


/*
|--------------------------------------------------------------------------
| Document Routes
|--------------------------------------------------------------------------
*/

$router->get('/documents', 'DocumentController@index');
$router->get('/documents/upload', 'DocumentController@upload');
$router->post('/documents/store', 'DocumentController@store');

$router->get('/documents/delete', 'DocumentController@delete');
$router->post('/documents/delete', 'DocumentController@delete');


/*
|--------------------------------------------------------------------------
| Report Routes
|--------------------------------------------------------------------------
*/

$router->get('/reports', 'ReportController@index');
$router->get('/reports/project', 'ReportController@projectReport');
$router->get('/reports/member', 'ReportController@memberReport');


/*
|--------------------------------------------------------------------------
| Profile, User Management, Attendance & Accounting Routes
|--------------------------------------------------------------------------
*/

$router->get('/profile', 'ProfileController@edit');
$router->post('/profile/update', 'ProfileController@update');

$router->get('/users', 'UserController@index');
$router->post('/users/update-role', 'UserController@updateRole');
$router->post('/users/bulk-update-role', 'UserController@bulkUpdateRole');

$router->get('/attendance', 'AttendanceController@index');
$router->get('/attendance/my', 'AttendanceController@myAttendance');
$router->post('/attendance/approve', 'AttendanceController@approve');
$router->post('/attendance/reject', 'AttendanceController@reject');
$router->post('/attendance/bulk-action', 'AttendanceController@bulkAction');

$router->get('/accounting', 'AccountingController@index');
$router->post('/accounting/store', 'AccountingController@store');
$router->post('/accounting/delete', 'AccountingController@delete');

$router->get('/account-headers', 'AccountHeaderController@index');
$router->post('/account-headers/store', 'AccountHeaderController@store');
$router->post('/account-headers/update', 'AccountHeaderController@update');
$router->post('/account-headers/delete', 'AccountHeaderController@delete');

$router->get('/bug-sheet', 'BugSheetController@index');
$router->post('/bug-sheet/store', 'BugSheetController@store');
$router->post('/bug-sheet/update', 'BugSheetController@update');
$router->post('/bug-sheet/delete', 'BugSheetController@delete');

$router->get('/notifications/read', 'NotificationController@read');
$router->post('/notifications/mark-all-read', 'NotificationController@markAllRead');