<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_bulk_csv_import_handles_500_rows_quickly_and_skips_duplicates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Build UTF-8 BOM CSV with 500 unique rows + 2 duplicate rows
        $lines = ["\xEF\xBB\xBFno,user,password,profile,nas,Harga Paket,Tanggal Aktivasi,Tanggal Pembayaran,name,phone,address"];
        for ($i = 1; $i <= 500; $i++) {
            $lines[] = "{$i},pppoe{$i},pass{$i},15Mbps,NAS-MKS-1,180000,02/08/2026,15,Pelanggan {$i},08120000{$i},Jl. Makassar No {$i}";
        }
        // Duplicate by router_user and duplicate by name
        $lines[] = "501,pppoe1,pass1,15Mbps,NAS-MKS-1,180000,02/08/2026,15,Nama Berbeda,08129999001,Makassar";
        $lines[] = "502,pppoe9999,pass2,15Mbps,NAS-MKS-1,180000,02/08/2026,15,Pelanggan 2,08129999002,Makassar";

        $csvContent = implode("\n", $lines);
        $file = UploadedFile::fake()->createWithContent('pelanggan.csv', $csvContent);

        $start = microtime(true);
        $response = $this->actingAs($admin)->post('/admin/pelanggan/import', [
            'file_excel' => $file,
        ]);
        $elapsed = microtime(true) - $start;

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertStringContainsString('500 data berhasil ditambahkan', (string) session('success'));
        $this->assertStringContainsString('2 data dilewati karena duplikat', (string) session('success'));

        $this->assertSame(500, User::where('role', 'client')->count());

        $sample = User::where('router_user', 'pppoe250')->first();
        $this->assertNotNull($sample);
        $this->assertSame('Pelanggan 250', $sample->name);
        $this->assertSame('2026-08-02', $sample->activation_date);
        $this->assertTrue(Hash::check('12345678', $sample->password));

        // 500 rows must complete well under 3 seconds (was ~150s with per-row bcrypt)
        $this->assertLessThan(3.0, $elapsed, "Import took {$elapsed}s, expected < 3.0s");
    }

    public function test_semicolon_delimited_csv_import_works(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $csv = "no;user;password;profile;nas;Harga Paket;Tanggal Aktivasi;Tanggal Pembayaran;name;phone;address\n"
             . "1;semi_user1;secret;10Mbps;NAS-1;150000;10/01/2026;20;Pelanggan Semicolon;08123456789;Makassar\n";

        $file = UploadedFile::fake()->createWithContent('excel-id.csv', $csv);

        $this->actingAs($admin)
            ->post('/admin/pelanggan/import', ['file_excel' => $file])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user = User::where('router_user', 'semi_user1')->first();
        $this->assertNotNull($user);
        $this->assertSame('Pelanggan Semicolon', $user->name);
        $this->assertSame('2026-01-10', $user->activation_date);
        $this->assertSame('aktif', $user->status);
    }

    public function test_csv_import_reads_status_column_and_aliases_with_default_fallback(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $csv = "no,user,password,profile,nas,Harga Paket,Tanggal Aktivasi,Tanggal Pembayaran,name,phone,address,Status\n"
             . "1,st_aktif,p1,15Mbps,NAS-1,150000,10/01/2026,20,User Aktif,08120001,Makassar,aktif\n"
             . "2,st_diisolir,p2,15Mbps,NAS-1,150000,10/01/2026,20,User Diisolir,08120002,Makassar,diisolir\n"
             . "3,st_isolir,p3,15Mbps,NAS-1,150000,10/01/2026,20,User Isolir,08120003,Makassar,Isolir\n"
             . "4,st_nonaktif,p4,15Mbps,NAS-1,150000,10/01/2026,20,User Nonaktif,08120004,Makassar,Non-Aktif\n"
             . "5,st_active,p5,15Mbps,NAS-1,150000,10/01/2026,20,User Active,08120005,Makassar,ACTIVE\n"
             . "6,st_terminate,p6,15Mbps,NAS-1,150000,10/01/2026,20,User Terminate,08120006,Makassar,terminate\n"
             . "7,st_kosong,p7,15Mbps,NAS-1,150000,10/01/2026,20,User Kosong,08120007,Makassar,\n";

        $file = UploadedFile::fake()->createWithContent('status-import.csv', $csv);

        $this->actingAs($admin)
            ->post('/admin/pelanggan/import', [
                'file_excel' => $file,
                'default_status' => 'diisolir',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('aktif', User::where('router_user', 'st_aktif')->value('status'));
        $this->assertSame('diisolir', User::where('router_user', 'st_diisolir')->value('status'));
        $this->assertSame('diisolir', User::where('router_user', 'st_isolir')->value('status'));
        $this->assertSame('diisolir', User::where('router_user', 'st_nonaktif')->value('status'));
        $this->assertSame('aktif', User::where('router_user', 'st_active')->value('status'));
        $this->assertSame('diisolir', User::where('router_user', 'st_terminate')->value('status'));
        $this->assertSame('diisolir', User::where('router_user', 'st_kosong')->value('status'));
    }

    public function test_csv_import_applies_default_status_when_status_column_is_absent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $csv = "no,user,password,profile,nas,Harga Paket,Tanggal Aktivasi,Tanggal Pembayaran,name,phone,address\n"
             . "1,batch_isolir,p1,15Mbps,NAS-1,150000,10/01/2026,20,Batch Isolir,08120099,Makassar\n";

        $file = UploadedFile::fake()->createWithContent('no-status-col.csv', $csv);

        $this->actingAs($admin)
            ->post('/admin/pelanggan/import', [
                'file_excel' => $file,
                'default_status' => 'diisolir',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('diisolir', User::where('router_user', 'batch_isolir')->value('status'));
    }
}
