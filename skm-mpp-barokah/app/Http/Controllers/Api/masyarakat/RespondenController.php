<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RespondenController extends Controller
{
    public function store(Request $request)
    {
        // 1) Normalisasi input (trim + spasi ganda jadi 1)
        $request->merge([
            'nama' => $this->normalize($request->input('nama')),
            'pekerjaan' => $this->normalize($request->input('pekerjaan')),
            'alamat' => $this->normalize($request->input('alamat')),
        ]);

        // 2) Validasi utama + pesan Indonesia lengkap
        //    (Pastikan frontend mengirim header Accept: application/json agar error keluar JSON 422)
        $request->validate([
            'nama' => [
                'required',
                'string',
                'min:3',
                'max:150',
                'regex:/^[\pL\s\.\'\-]+$/u',
                function ($attribute, $value, $fail) {
                    if ($this->isMeaninglessInput($value, false)) {
                        $fail('Nama harus diisi sesuai data sebenarnya, tidak boleh hanya tanda strip atau simbol.');
                    }
                },
            ],
            'umur' => ['required', 'integer', 'min:17', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pendidikan' => ['required', 'in:SMA/Sederajat,D3,S1,S2,Lainnya'],
            'pekerjaan' => [
                'required',
                'string',
                'min:3',
                'max:150',
                'regex:/^[\pL\s\.\'\/,\-]+$/u',
                function ($attribute, $value, $fail) {
                    if ($this->isMeaninglessInput($value, false)) {
                        $fail('Pekerjaan harus diisi sesuai data sebenarnya, tidak boleh hanya tanda strip atau simbol.');
                    }
                },
            ],
            'alamat' => [
                'required',
                'string',
                'min:10',
                'max:500',
                function ($attribute, $value, $fail) {
                    if ($this->isMeaninglessInput($value, true)) {
                        $fail('Alamat harus diisi sesuai data sebenarnya, tidak boleh hanya tanda strip atau simbol.');
                    }
                },
            ],
        ], [
            // NAMA
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.string'   => 'Nama lengkap tidak valid.',
            'nama.min'      => 'Nama minimal 3 karakter.',
            'nama.max'      => 'Nama maksimal 150 karakter.',
            'nama.regex'    => 'Nama hanya boleh berisi huruf, spasi, titik, petik, dan tanda hubung.',

            // UMUR
            'umur.required' => 'Umur wajib diisi.',
            'umur.integer'  => 'Umur harus berupa angka.',
            'umur.min'      => 'Umur minimal 17 tahun.',
            'umur.max'      => 'Umur maksimal 100 tahun.',

            // JENIS KELAMIN
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis kelamin tidak valid.',

            // PENDIDIKAN
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'pendidikan.in'       => 'Pendidikan terakhir tidak valid.',

            // PEKERJAAN
            'pekerjaan.required' => 'Pekerjaan wajib diisi.',
            'pekerjaan.string'   => 'Pekerjaan tidak valid.',
            'pekerjaan.min'      => 'Pekerjaan minimal 3 karakter.',
            'pekerjaan.max'      => 'Pekerjaan maksimal 150 karakter.',
            'pekerjaan.regex'    => 'Pekerjaan hanya boleh berisi huruf, spasi, koma, garis miring, titik, petik, dan tanda hubung.',

            // ALAMAT
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string'   => 'Alamat tidak valid.',
            'alamat.min'      => 'Alamat minimal 10 karakter.',
            'alamat.max'      => 'Alamat maksimal 500 karakter.',
        ]);

        // 3) Anti asal-asalan: huruf berulang (aaaaa / zzzzz)
        if ($this->isRepeatedChars($request->nama)) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => [
                    'nama' => ['Nama tidak valid (huruf berulang).']
                ]
            ], 422);
        }

        if ($this->isRepeatedChars($request->pekerjaan)) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => [
                    'pekerjaan' => ['Pekerjaan tidak valid (huruf berulang).']
                ]
            ], 422);
        }

        // 4) Anti asal-asalan: blacklist kata iseng
        if ($this->containsBlacklistedWord($request->nama)) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => [
                    'nama' => ['Nama terdeteksi tidak valid.']
                ]
            ], 422);
        }

        if ($this->containsBlacklistedWord($request->pekerjaan)) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => [
                    'pekerjaan' => ['Pekerjaan terdeteksi tidak valid.']
                ]
            ], 422);
        }

        if ($this->containsBlacklistedWord($request->alamat)) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => [
                    'alamat' => ['Alamat terdeteksi tidak valid.']
                ]
            ], 422);
        }

        // 5) Simpan ke DB
        $id = DB::table('responden')->insertGetId([
            'nama_lengkap' => $request->nama,
            'usia' => (int) $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'pendidikan_terakhir' => $request->pendidikan,
            'pekerjaan' => $request->pekerjaan,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'id_responden' => $id
        ]);
    }

    private function normalize(?string $value): string
    {
        $value = trim((string) $value);
        return preg_replace('/\s+/u', ' ', $value) ?? '';
    }

    private function isRepeatedChars(string $value): bool
    {
        $v = preg_replace('/\s+/u', '', mb_strtolower($value));
        // minimal 5 char dan semuanya sama (aaaaa / zzzzz)
        return (mb_strlen($v) >= 5) && preg_match('/^(.)\1+$/u', $v);
    }

    private function containsBlacklistedWord(string $value): bool
    {
        $v = mb_strtolower($value);
        $blacklist = ['asdf', 'qwerty', 'test', 'tes', 'coba', 'aaaa', 'xxxxx', 'dummy'];

        foreach ($blacklist as $word) {
            if (str_contains($v, $word)) {
                return true;
            }
        }

        return false;
    }

    private function isMeaninglessInput(string $value, bool $allowNumbers = false): bool
    {
        $value = trim($value);

        if ($value === '') {
            return true;
        }

        if ($allowNumbers) {
            $cleaned = preg_replace('/[^0-9\pL]/u', '', $value) ?? '';
            return $cleaned === '';
        }

        $cleaned = preg_replace('/[^\pL]/u', '', $value) ?? '';
        return $cleaned === '';
    }
}