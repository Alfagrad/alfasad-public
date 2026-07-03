<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Support\Collection;

class EmployesController extends Controller
{

    private static ?Collection $employesDepartments = null;

    public function open()
    {
        return view('employes.employes', ['employesDepartments' => $this->getEmployesDepartments()]);
    }

    public function employes()
    {
        return view('employes.employes', ['employesDepartments' => $this->getEmployesDepartments()]);
    }



    public function private()
    {
        $isInnerPart = true;
        return view('employes.employes', [
            'employesDepartments' => $this->getEmployesDepartments(),
            'isInnerPart' => $isInnerPart,
        ]);
    }

    private function getEmployesDepartments(): Collection
    {
        return self::$employesDepartments ??= Employees::orderBy('sort_row', 'desc')->get()->groupBy('order');
    }
}
