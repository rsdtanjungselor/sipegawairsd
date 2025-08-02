<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PegawaiImport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Anak;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Tambahkan filter jika bukan admin
        if (!auth()->user()->hasRole('Admin')) {
            $query->where('status_pegawai', '!=', 'PEGAWAI LUAR');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('ruangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pegawai', $request->status);
        }

        if ($request->filled('tmt')) {
            $tmt = $request->tmt;
            if (preg_match('/^\d{4}$/', $tmt)) {
                $query->whereYear('tmt', $tmt);
            } elseif (preg_match('/^\d{4}-\d{2}$/', $tmt)) {
                $query->where('tmt', 'like', "$tmt%");
            } else {
                $query->whereDate('tmt', $tmt);
            }
        }

        if ($request->filled('lama_kerja')) {
            preg_match('/(\d+)\s*tahun\s*(\d+)?\s*bulan?/', strtolower($request->lama_kerja), $matches);
            $tahun = isset($matches[1]) ? (int)$matches[1] : 0;
            $bulan = isset($matches[2]) ? (int)$matches[2] : 0;

            $targetDateStart = Carbon::now()->subYears($tahun)->subMonths($bulan)->startOfMonth();
            $targetDateEnd = $targetDateStart->copy()->endOfMonth();

            $query->whereBetween('tmt', [$targetDateStart, $targetDateEnd]);
        }

        $tmtData = User::whereNotNull('tmt')
            ->selectRaw('YEAR(tmt) as tahun, MONTH(tmt) as bulan, DAY(tmt) as tanggal')
            ->orderByDesc('tmt')
            ->get()
            ->groupBy('tahun')
            ->map(function ($items) {
                return $items->groupBy('bulan')->map(function ($bulanGroup) {
                    return $bulanGroup->pluck('tanggal')->unique()->sort()->values();
                });
            });

        $tmtAll = User::whereNotNull('tmt')->pluck('tmt');
        $lamaKerjaOptions = $tmtAll->map(function ($tmt) {
            $diff = Carbon::parse($tmt)->diff(Carbon::now());
            return sprintf('%d Tahun %d Bulan', $diff->y, $diff->m);
        })->unique()->sortBy(function ($item) {
            [$y, $m] = sscanf($item, '%d Tahun %d Bulan');
            return $y * 12 + $m;
        })->values();

        $pegawais = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('pegawai.index', [
            'pegawais' => $pegawais,
            'tmtData' => $tmtData,
            'lamaKerjaOptions' => $lamaKerjaOptions,
        ]);
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name');
        return view('pegawai.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required', 
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|exists:roles,name',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'no_hp' => 'nullable|string|max:20',
            'status_tanggungan' => 'nullable|string|max:50',
            'nama_pasangan' => 'nullable|string|max:100',
            'tempat_lahir_pasangan' => 'nullable|string|max:100',
            'tanggal_lahir_pasangan' => 'nullable|date',
            'tanggal_perkawinan' => 'nullable|date',
            'alamat_pasangan' => 'nullable|string|max:255',
            'jumlah_anak' => 'nullable|integer|min:0',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'jenis_jabatan' => 'nullable|string|max:50',
            'atasan_id' => 'nullable|exists:users,id',
            'bidang' => 'nullable|string|max:100',
            'sub_bidang' => 'nullable|string|max:100',
            'kepala_ruangan_id' => 'nullable|exists:users,id',
        ]);

        $umur = $request->tanggal_lahir ? Carbon::parse($request->tanggal_lahir)->age : null;
        $lamaKerja = $request->tmt ? Carbon::parse($request->tmt)->diff(Carbon::now())->format('%y Tahun %m Bulan') : null;
        $fotoPath = $request->file('foto')?->store('foto_pegawai', 'public');

        $user = User::create(array_merge($request->only([
            'name', 'email', 'nip', 'pangkat', 'jabatan','jenis_jabatan','tmt',
            'tempat_lahir', 'tanggal_lahir', 'agama', 'jenis_kelamin',
            'nik', 'status_pegawai', 'pendidikan_terakhir', 'ruangan',
            'keterangan_pensiun', 'alamat', 'alamat_rt', 'alamat_rw',
            'alamat_kel', 'alamat_kec', 'alamat_kab', 'alamat_prov',
            'status_perkawinan', 'nama_pasangan', 'tempat_lahir_pasangan', 'tanggal_lahir_pasangan',
            'tanggal_perkawinan', 'alamat_pasangan', 'jumlah_anak', 'jumlah_tanggungan','no_hp','status_tanggungan','atasan_id','bidang','sub_bidang', 'kepala_ruangan_id'
        ]), [
            'password' => Hash::make($request->password),
            'foto' => $fotoPath,
            'umur' => $umur,
            'lama_kerja' => $lamaKerja,
        ]));

        $user->assignRole($request->role);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function profil()
    {
        $pegawai = auth()->user()->load('riwayatKarier', 'riwayatTerakhir', 'mutasiTerakhir', 'riwayatPendidikan');
        return view('pegawai.show', compact('pegawai'));
    }

    public function show($id = null)
    {
        $relations = ['roles', 'riwayatKarier', 'riwayatTerakhir', 'riwayatPendidikan', 'riwayatPelatihan',  'mutasiTerakhir','anak'];
        $pegawai = $id ? User::with($relations)->findOrFail($id) : auth()->user()->load($relations);
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit($id = null)
    {
        
        $pegawai = $id ? User::with('riwayatKarier', 'anak')->findOrFail($id) : auth()->user();
        $listPegawai = User::orderBy('name')->get();

        if (auth()->id() !== $pegawai->id && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $riwayat = $pegawai->riwayatKarier()->orderByDesc('tanggal_perubahan')->first();
        $roles = auth()->user()->hasRole('Admin') ? Role::pluck('name', 'name') : null;

        return view('pegawai.edit', compact('pegawai', 'roles', 'riwayat', 'listPegawai'));

    }

    public function update(Request $request, $id = null)
    {
        $pegawai = $id ? User::findOrFail($id) : auth()->user();

        if ($id && auth()->id() !== $pegawai->id && !auth()->user()->hasRole('Admin')) {
            abort(403);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pegawai->id,
            'tanggal_lahir' => 'nullable|date',
            'tmt' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'no_hp' => 'nullable|string|max:20',
            'nama_pasangan' => 'nullable|string|max:100',
            'jumlah_anak' => 'nullable|integer|min:0',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'status_tanggungan' => 'nullable|in:Ditanggung,Menanggung',
            'jenis_jabatan' => 'nullable|string|max:50',
            'atasan_id' => 'nullable|exists:users,id',
            'bidang' => 'nullable|string|max:100',
            'sub_bidang' => 'nullable|string|max:100',
            'kepala_ruangan_id' => 'nullable|exists:users,id',
        ];

        if (auth()->user()->hasRole('Admin')) {
            $rules['role'] = 'required|exists:roles,name';
            $rules['password'] = 'nullable|string|min:6';
        }

        $request->validate($rules);

        $umur = $request->tanggal_lahir ? Carbon::parse($request->tanggal_lahir)->age : null;
        $lamaKerja = $request->tmt ? Carbon::parse($request->tmt)->diff(Carbon::now())->format('%y Tahun %m Bulan') : null;

        $data = $request->only([
            'name', 'email', 'nip', 'pangkat', 'jabatan','jenis_jabatan', 'tmt',
            'tempat_lahir', 'tanggal_lahir', 'agama', 'jenis_kelamin',
            'nik', 'status_pegawai', 'pendidikan_terakhir', 'ruangan',
            'keterangan_pensiun', 'alamat', 'alamat_rt', 'alamat_rw',
            'alamat_kel', 'alamat_kec', 'alamat_kab', 'alamat_prov',
            'status_perkawinan', 'nama_pasangan', 'tempat_lahir_pasangan', 'tanggal_lahir_pasangan',
            'tanggal_perkawinan', 'alamat_pasangan', 'jumlah_anak', 'jumlah_tanggungan','no_hp','status_tanggungan',
            'atasan_id','bidang','sub_bidang', 'kepala_ruangan_id',
        ]);

        $data['umur'] = $umur;
        $data['lama_kerja'] = $lamaKerja;

        if ($request->hasFile('foto')) {
            if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
                Storage::disk('public')->delete($pegawai->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_pegawai', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        // Tangani input kepala ruangan
        $inputKepala = $request->input('kepala_ruangan_id');

        if ($inputKepala === null || $inputKepala === '') {
            // Jika pilih "Tidak Ada Kepala Ruangan"
            $data['kepala_ruangan_id'] = null;
        } elseif ((int)$inputKepala === $pegawai->id) {
            // Jika pilih "Saya Sendiri Kepala Ruangan"
            $data['kepala_ruangan_id'] = $pegawai->id;
        } else {
            // Jika pilih pegawai lain
            $data['kepala_ruangan_id'] = $inputKepala;
        }



        $pegawai->update($data);

        // Update data anak
        $pegawai->anak()->delete();
        if ($request->filled('nama_anak')) {
            foreach ($request->nama_anak as $index => $nama) {
                Anak::create([
                    'user_id' => $pegawai->id,
                    'nama' => $nama,
                    'tempat_lahir' => $request->tempat_lahir_anak[$index] ?? null,
                    'tanggal_lahir' => $request->tanggal_lahir_anak[$index] ?? null,
                    'nama_orangtua' => $pegawai->nama_pasangan ?? $pegawai->name,
                ]);
            }
        }

        if (auth()->user()->hasRole('Admin') && $request->filled('role')) {
            $pegawai->syncRoles([$request->role]);
        }

        return redirect()->route(auth()->user()->hasRole('Admin') ? 'pegawai.index' : 'pegawai.profile')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pegawai = User::findOrFail($id);

        if ($pegawai->foto && Storage::disk('public')->exists($pegawai->foto)) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function showImportForm()
    {
        return view('pegawai.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx,csv'
        ]);

        Excel::import(new PegawaiImport, $request->file('file'));

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diimport.');
    }

    public function cetakPdf($id)
    {
        $pegawai = User::with(['riwayatKarier', 'riwayatPendidikan', 'riwayatPelatihan', 'anak'])->findOrFail($id);

        $pdf = Pdf::loadView('pegawai.pdf', compact('pegawai'));
        return $pdf->stream('Profil_' . $pegawai->name . '.pdf');
    }

    public function cetakKp4($id)
    {
        $pegawai = User::with('anak')->findOrFail($id);
    
        $pdf = Pdf::loadView('pegawai.kp4', compact('pegawai'))
                  ->setPaper([0, 0, 595.276, 935.433], 'portrait'); // F4 size in points (72dpi)
    
        return $pdf->stream('KP4_' . $pegawai->name . '.pdf');
    }

    public function showUpdateMassalForm()
    {
        return view('pegawai.update-massal');
    }

    public function previewUpdateMassal(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx']);

        $collection = Excel::toCollection(null, $request->file('file'))[0];
        $header = $collection->first();
        $rows = $collection->skip(1);

        $preview = [];

        foreach ($rows as $row) {
            $nip = trim($row[0]);
            if (!$nip) continue;

            $user = \App\Models\User::where('nip', $nip)->first();
            if ($user) {
                $preview[] = [
                    'user' => $user,
                    'new_data' => [
                        'name' => $row[1] ?? $user->name,
                        'ruangan' => $row[2] ?? $user->ruangan,
                        'status_pegawai' => $row[3] ?? $user->status_pegawai,
                        'tmt' => isset($row[4]) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[4])->format('Y-m-d') : $user->tmt,
                    ]
                ];
            }
        }

        return view('pegawai.preview-update-massal', compact('preview'));
    }

    public function saveUpdateMassal(Request $request)
    {
        $data = unserialize(base64_decode($request->data));

        foreach ($data as $row) {
            $user = $row['user'];
            $new = $row['new_data'];

            $user->update([
                'name' => $new['name'],
                'ruangan' => $new['ruangan'],
                'status_pegawai' => $new['status_pegawai'],
                'tmt' => $new['tmt'],
            ]);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui secara massal.');
    }


    

}
