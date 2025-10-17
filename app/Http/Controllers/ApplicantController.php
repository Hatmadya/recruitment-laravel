<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index()
    {
        $applicants = Applicant::all();
        return view('applicants.index', compact('applicants'));
    }

    public function create()
    {
        return view('applicants.create');
    }

    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:150',
            'graduated_from' => 'required|string|max:255',
             'gpa' => ['required','numeric','between:2,4','regex:/^\d(\.\d{1,2})?$/'],
            'portfolio' => 'nullable|string',
        ], [
            'gpa.max' => 'Nilai IPK tidak boleh lebih dari 4.00',
        ]);

        Applicant::create($request->only(['name', 'graduated_from', 'gpa', 'portfolio']));

        return redirect()->route('applicants.index')->with('success', 'Data pelamar berhasil ditambahkan.');
    }

    public function edit(Applicant $applicant)
    {
        return view('applicants.edit', compact('applicant'));
    }

    public function update(Request $request, Applicant $applicant)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'graduated_from' => 'required|string|max:255',
            'gpa' => ['required','numeric','between:2,4','regex:/^\d(\.\d{1,2})?$/'],
            'portfolio' => 'nullable|string',
        ], [
            'gpa.max' => 'Nilai IPK tidak boleh lebih dari 4.00',
        ]);

        $applicant->update($request->only(['name', 'graduated_from', 'gpa', 'portfolio']));
        return redirect()->route('applicants.index')->with('success', 'Data pelamar berhasil diperbarui.');
    }

    public function destroy(Applicant $applicant)
    {
        $applicant->delete();
        return redirect()->route('applicants.index')->with('success', 'Data pelamar berhasil dihapus.');
    }
}
