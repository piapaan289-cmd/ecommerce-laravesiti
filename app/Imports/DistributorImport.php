<?php

namespace App\Imports;

use App\Models\Distributor;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DistributorImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Distributor([
            'name' => $row['name'] ?? '',
            'address' => $row['address'] ?? '',
            'phone' => $row['phone'] ?? '',
            'email' => $row['email'] ?? '',
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:distributors,email',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'name.required' => 'Nama distributor wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.unique' => 'Email sudah terdaftar!',
        ];
    }
}