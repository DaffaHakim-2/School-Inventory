
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom profil dan mempertahankan data akun lama.
     */
    public function up(): void
    {
        // 1. Tambahkan kolom profil dalam kondisi nullable
        // agar data pengguna lama tetap aman selama proses backfill.
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');

            $table->date('birthday')->nullable()->after('email');

            $table->enum('gender', [
                'male',
                'female',
                'prefer_not_to_say',
            ])->nullable()->after('birthday');

            $table->string('profile_photo_path')->nullable()->after('gender');
        });

        // 2. Ambil seluruh akun lama.
        $users = DB::table('users')->select('id', 'name')->get();

        // 3. Isi first_name dan last_name berdasarkan name.
        foreach ($users as $user) {
            $fullName = trim($user->name);

            // Pisahkan berdasarkan spasi pertama.
            $nameParts = preg_split('/\s+/', $fullName, 2);

            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'first_name' => mb_substr($firstName, 0, 100),
                    'last_name' => mb_substr($lastName, 0, 100),
                ]);
        }

        // 4. Jadikan first_name dan last_name wajib di database.
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable(false)->change();
            $table->string('last_name', 100)->nullable(false)->change();
        });
    }

    /**
     * Mengembalikan struktur tabel seperti sebelumnya.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'birthday',
                'gender',
                'profile_photo_path',
            ]);
        });
    }
};
