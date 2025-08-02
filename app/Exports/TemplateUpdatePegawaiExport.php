<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateUpdatePegawaiExport implements FromCollection, WithHeadings
{
    /**
     * Kolom-kolom yang tidak perlu/tidak boleh diedit massal
     */
    protected array $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'email',       // ❌ tidak diperlukan
        'foto',        // ❌ tidak perlu diubah massal
        'created_at',
        'updated_at',
    ];

    public function collection()
    {
        $columns = array_diff(
            Schema::getColumnListing('users'),
            $this->hidden
        );

        return User::select($columns)->orderBy('name')->get();
    }

    public function headings(): array
    {
        return array_diff(
            Schema::getColumnListing('users'),
            $this->hidden
        );
    }
}
