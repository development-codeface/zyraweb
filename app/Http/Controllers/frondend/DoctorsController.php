<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Facility;

class DoctorsController extends Controller
{

    public function index()
    {
        return $this->renderDoctorsPage();
    }

    public function search()
    {
        return $this->renderDoctorsPage();
    }

    public function profile(Doctor $doctor)
    {
        abort_unless($doctor->status === 'active', 404);

        $doctor->load('doctorDepartments.department');

        return view('frondend.doctors.profile', [
            'doctor' => $doctor,
            'facility' => Facility::with('content')->first(),
        ]);
    }

    protected function renderDoctorsPage()
    {
        $data['dcotor_data'] = Doctor::with('doctorDepartments.department')
            ->where('status', 'active')
            ->get();

        $data['doctorOptions'] = Doctor::query()
            ->where('status', 'active')
            ->with('doctorDepartments:id,doctor_id,department_id')
            ->orderBy('name')
            ->get(['id', 'name']);

        $data['departments'] = Department::query()
            ->orderBy('name')
            ->get(['id', 'name']);
        $data['facility'] = Facility::with('content')->first();

        return view('frondend.doctors.index', $data);
    }
}
