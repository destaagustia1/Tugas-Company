<?php
namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function edit(CompanyProfile $company_profile)
    {
        return view('company-profiles.edit', compact('company_profile'));
    }

    public function update(Request $request, CompanyProfile $company_profile)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $company_profile->update($validated);
        return redirect()->route('about')->with('success', 'Profil perusahaan berhasil diupdate!');
    }
}