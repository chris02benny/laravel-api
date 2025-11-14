<?php
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

//get all employees
Route::get('employees', [EmployeeController::class, 'getEmployee']);

//get specific employee
Route::get('employee/{id}',[EmployeeController::class, 'getEmployeeById']);

//add employee
Route::post('addEmployee', [EmployeeController::class, 'addEmployee']);

//update employee
Route::put('updateEmployee/{id}', [EmployeeController::class, 'updateEmployee']);

//delete
Route::delete('deleteEmployee/{id}', [EmployeeController::class, 'deleteEmployee']);