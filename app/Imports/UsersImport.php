<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $data = $row->toArray();

            $validator = Validator::make($data, [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                // 'phone' => 'required|string|unique:users,phone',
                // 'role' => 'required|in:admin,user,manager',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                info($validator->errors());
                // ممكن تخزنهم في جلسة أو ملف أو تعرضهم بعدين
                continue; // تجاهل الصف غير الصالح
            }

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                // 'phone' => $data['phone'],
                // 'role' => $data['role'],
                'password' => Hash::make($data['password']),
            ]);
        }
    }
}
