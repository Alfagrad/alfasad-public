<?php

namespace App\Http\Controllers;

use App\Models\Employees;

class EmployesController extends Controller
{

    public function open()
    {
        $employesDepartments =Employees::orderBy('sort_row', 'desc')->get()->groupBy('order');
        return view('employes.employes', compact('employesDepartments'));
    }

    public function employes()
    {
        $employesDepartments = Employees::orderBy('sort_row', 'desc')->get()->groupBy('order');
        return view('employes.employes', compact('employesDepartments'));
    }



    public function private()
    {
        $isInnerPart = true;
        $employesDepartments = Employees::orderBy('sort_row', 'desc')->get()->groupBy('order');
        return view('employes.employes', compact('employesDepartments', 'isInnerPart'));
    }
}
