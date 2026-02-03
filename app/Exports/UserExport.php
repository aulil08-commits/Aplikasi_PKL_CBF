<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserExport implements FromCollection, WithHeadings
{
    protected $type;

    public function __construct($type = 'all')
    {
        $this->type = $type; // all / siswa / dudi
    }

    public function collection()
    {
        $query = User::query();

        if ($this->type !== 'all') {
            $query->where('role', $this->type);
        }

        return $query->select('id', 'name', 'email', 'role')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Role'];
    }
}
