<?php

namespace Tests\Feature;

use App\Database\Seeds\InitialDataSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class StayEaseTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = InitialDataSeeder::class;

    protected function setUp(): void
    {
        ob_start();
        parent::setUp();
        ob_end_clean();
    }

    public function testProtectedRoutesRedirectWhenUnauthenticated(): void
    {
        foreach (['/dashboard', '/kamar', '/tamu', '/reservasi', '/account'] as $route) {
            $result = $this->get($route);
            $result->assertRedirect();
            $this->assertStringEndsWith('/login', $result->getRedirectUrl());
        }
    }

    public function testLoginAndDashboardDynamicStats(): void
    {
        $response = $this->withSession([])->post('/login', [
            csrf_token() => csrf_hash(),
            'username'   => 'admin',
            'password'   => 'GantiPasswordIni123!',
        ]);

        $response->assertRedirect();
        $this->assertStringEndsWith('/dashboard', $response->getRedirectUrl());

        $dashboard = $this->withSession([
            'user_id'    => 1,
            'nama'       => 'Administrator',
            'username'   => 'admin',
            'role'       => 'admin',
            'isLoggedIn' => true,
        ])->get('/dashboard');

        $dashboard->assertOK();
        $dashboard->assertSee('Total Kamar');
        $dashboard->assertSee('Administrator');
    }

    public function testKamarCrudFlow(): void
    {
        $session = [
            'user_id'    => 1,
            'nama'       => 'Administrator',
            'username'   => 'admin',
            'role'       => 'admin',
            'isLoggedIn' => true,
        ];

        $create = $this->withSession($session)->post('/kamar/store', [
            csrf_token()  => csrf_hash(),
            'nomor_kamar' => '201',
            'tipe_kamar'  => 'Executive',
            'harga'       => 750000,
            'kapasitas'   => 2,
            'status'      => 'Tersedia',
        ]);
        $create->assertRedirect();
        $this->assertStringEndsWith('/kamar', $create->getRedirectUrl());

        $this->seeInDatabase('kamar', ['nomor_kamar' => '201', 'tipe_kamar' => 'Executive']);

        $row = $this->grabFromDatabase('kamar', 'id', ['nomor_kamar' => '201']);

        $update = $this->withSession($session)->post("/kamar/update/{$row}", [
            csrf_token()  => csrf_hash(),
            'nomor_kamar' => '201',
            'tipe_kamar'  => 'Executive Suite',
            'harga'       => 850000,
            'kapasitas'   => 3,
            'status'      => 'Terisi',
        ]);
        $update->assertRedirect();
        $this->seeInDatabase('kamar', ['id' => $row, 'tipe_kamar' => 'Executive Suite', 'status' => 'Terisi']);

        $delete = $this->withSession($session)->post("/kamar/delete/{$row}", [
            csrf_token() => csrf_hash(),
        ]);
        $delete->assertRedirect();
        $this->dontSeeInDatabase('kamar', ['id' => $row]);
    }

    public function testReservasiAutoCalculatesTotalHarga(): void
    {
        $session = [
            'user_id'    => 1,
            'nama'       => 'Administrator',
            'username'   => 'admin',
            'role'       => 'admin',
            'isLoggedIn' => true,
        ];

        $tamuId  = $this->grabFromDatabase('tamu', 'id', ['email' => 'andi@gmail.com']);
        $kamarId = $this->grabFromDatabase('kamar', 'id', ['nomor_kamar' => '101']);

        $create = $this->withSession($session)->post('/reservasi/store', [
            csrf_token()     => csrf_hash(),
            'kode_reservasi' => 'RSV-TEST-01',
            'tamu_id'        => $tamuId,
            'kamar_id'       => $kamarId,
            'check_in'       => '2026-12-29',
            'check_out'      => '2027-01-01',
            'status'         => 'Dikonfirmasi',
        ]);
        $create->assertRedirect();
        $this->seeInDatabase('reservasi', [
            'kode_reservasi' => 'RSV-TEST-01',
            'total_harga'    => 750000,
        ]);
    }

    public function testPetugasCannotAccessAccountManager(): void
    {
        $result = $this->withSession([
            'user_id'    => 2,
            'nama'       => 'Petugas Hotel',
            'username'   => 'petugas',
            'role'       => 'petugas',
            'isLoggedIn' => true,
        ])->get('/account');

        $result->assertRedirect();
        $this->assertStringEndsWith('/dashboard', $result->getRedirectUrl());
    }
}
