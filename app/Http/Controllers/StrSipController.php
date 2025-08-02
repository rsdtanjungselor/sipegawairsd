<?php

namespace App\Http\Controllers;

use App\Models\StrSip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StrSipExport;
use App\Models\StrSipLog;


class StrSipController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
    
        $query = $user->hasRole('Admin')
            ? StrSip::with('user')
            : $user->strSip()->with('user');
    
        // Filter pencarian berdasarkan nama pegawai atau nomor STR/SIP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhere('nomor', 'like', "%{$search}%");
            });
        }
    
        // Filter jenis dokumen
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        // Filter status masa berlaku
        if ($request->filled('status')) {
            if ($request->status == 'aktif') {
                $query->whereNotNull('tanggal_berlaku')->where('tanggal_berlaku', '>=', now()->addMonths(3));
            } elseif ($request->status == 'kadaluarsa') {
                $query->whereNotNull('tanggal_berlaku')->where('tanggal_berlaku', '<', now()->addMonths(3));
            } elseif ($request->status == 'seumur_hidup') {
                $query->whereNull('tanggal_berlaku');
            }
        }
    
        $data = $query->orderBy('tanggal_berlaku', 'asc')->get();
    
        return view('str-sip.index', compact('data'));
    }
    

    public function create()
    {
        return view('str-sip.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:STR,SIP',
            'nomor' => 'required|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            // Validasi fleksibel tergantung apakah STR dan seumur_hidup dicentang
            'tanggal_berlaku' => ($request->jenis === 'STR' && $request->has('seumur_hidup'))
                ? 'nullable|date'
                : 'required|date|after_or_equal:tanggal_terbit',
            'file_path' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->only(['jenis', 'nomor', 'tanggal_terbit']);
        $data['tanggal_berlaku'] = ($request->jenis === 'STR' && $request->has('seumur_hidup'))
            ? null
            : $request->tanggal_berlaku;

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('str_sip', 'public');
        }

        $request->user()->strSip()->create($data);

        return redirect()->route('str-sip.index')->with('success', 'Data STR/SIP berhasil disimpan.');
    }


    public function edit($id)
    {
        $strSip = StrSip::findOrFail($id);

        if (Auth::id() !== $strSip->user_id && !Auth::user()->hasRole('Admin')) {
            abort(403);
        }

        return view('str-sip.edit', compact('strSip'));
    }

    public function update(Request $request, $id)
    {
        $strSip = StrSip::findOrFail($id);
    
        if (Auth::id() !== $strSip->user_id && !Auth::user()->hasRole('Admin')) {
            abort(403);
        }

          // Simpan data lama ke log
        StrSipLog::create([
            'str_sip_id' => $strSip->id,
            'edited_by' => auth()->id(),
            'data_lama' => $strSip->only([
                'jenis', 'nomor', 'tanggal_terbit', 'tanggal_berlaku', 'file_path'
            ])
        ]);
    
        $request->validate([
            'jenis' => 'required|in:STR,SIP',
            'nomor' => 'required|string|max:100',
            'tanggal_terbit' => 'nullable|date',
            'file_path' => 'nullable|file|mimes:pdf|max:2048',
        ]);
    
        // Jika checkbox "seumur hidup" dicentang, tanggal_berlaku = null
        $tanggalBerlaku = $request->has('seumur_hidup') ? null : $request->input('tanggal_berlaku');
    
        if (!$request->has('seumur_hidup')) {
            $request->validate([
                'tanggal_berlaku' => 'required|date',
            ]);
        }
    
        $data = [
            'jenis' => $request->jenis,
            'nomor' => $request->nomor,
            'tanggal_terbit' => $request->tanggal_terbit,
            'tanggal_berlaku' => $tanggalBerlaku,
        ];
    
        if ($request->hasFile('file_path')) {
            if ($strSip->file_path && Storage::disk('public')->exists($strSip->file_path)) {
                Storage::disk('public')->delete($strSip->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('str_sip', 'public');
        }
    
        $strSip->update($data);
    
        return redirect()->route('str-sip.index')->with('success', 'Data STR/SIP berhasil diperbarui.');
    }
    

    public function destroy($id)
    {
        $strSip = StrSip::findOrFail($id);

        if (Auth::id() !== $strSip->user_id && !Auth::user()->hasRole('Admin')) {
            abort(403);
        }

        if ($strSip->file_path && Storage::disk('public')->exists($strSip->file_path)) {
            Storage::disk('public')->delete($strSip->file_path);
        }

        $strSip->delete();

        return redirect()->route('str-sip.index')->with('success', 'Data STR/SIP berhasil dihapus.');
    }

    public function export(Request $request)
    {
        return Excel::download(new StrSipExport($request), 'data-str-sip.xlsx');
    }
}
