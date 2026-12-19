<?php

use App\Models\SportEquipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(Tests\TestCase::class, RefreshDatabase::class);

function seedEquipments(): void
{
    $items = [
        ['name' => 'Bola Sepak', 'sport_type' => 'Football', 'stock' => 15],
        ['name' => 'Raket Badminton', 'sport_type' => 'Badminton', 'stock' => 20],
        ['name' => 'Bola Basket', 'sport_type' => 'Basketball', 'stock' => 12],
        ['name' => 'Raket Tenis', 'sport_type' => 'Tennis', 'stock' => 8],
        ['name' => 'Matras Yoga', 'sport_type' => 'Yoga', 'stock' => 10],
    ];

    foreach ($items as $item) {
        SportEquipment::create($item);
    }
}

test('1. registrasi berhasil', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Husnul Munawir',
        'email' => 'husnul@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('message', 'Registrasi berhasil.')
        ->assertJsonPath('user.email', 'husnul@example.com')
        ->assertJsonStructure(['message', 'user' => ['id', 'name', 'email'], 'token']);

    $this->assertDatabaseHas('users', ['email' => 'husnul@example.com']);
});

test('2. registrasi email duplikat', function () {
    User::factory()->create(['email' => 'husnul@example.com']);

    $response = $this->postJson('/api/register', [
        'name' => 'User Lain',
        'email' => 'husnul@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

test('3. login berhasil', function () {
    User::factory()->create([
        'email' => 'husnul@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'husnul@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('message', 'Login berhasil.')
        ->assertJsonPath('user.email', 'husnul@example.com')
        ->assertJsonStructure(['message', 'user', 'token']);
});

test('4. login dengan password salah', function () {
    User::factory()->create([
        'email' => 'husnul@example.com',
        'password' => 'password123',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'husnul@example.com',
        'password' => 'salahpass',
    ]);

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Email atau password salah.');
});

test('5. menampilkan seluruh data', function () {
    seedEquipments();

    $response = $this->getJson('/api/sport-equipments');

    $response->assertStatus(200)
        ->assertJsonCount(5, 'data')
        ->assertJsonStructure(['data' => [['id', 'name', 'sport_type', 'stock', 'created_at', 'updated_at']]]);

    $names = collect($response->json('data'))->pluck('name')->all();
    expect($names)->toContain('Bola Sepak', 'Raket Badminton', 'Bola Basket', 'Raket Tenis', 'Matras Yoga');
});

test('6. menampilkan detail data', function () {
    $equipment = SportEquipment::create([
        'name' => 'Bola Sepak',
        'sport_type' => 'Football',
        'stock' => 15,
    ]);

    $response = $this->getJson('/api/sport-equipments/'.$equipment->id);

    $response->assertStatus(200)
        ->assertJsonPath('data.id', $equipment->id)
        ->assertJsonPath('data.name', 'Bola Sepak')
        ->assertJsonPath('data.sport_type', 'Football')
        ->assertJsonPath('data.stock', 15);
});

test('7. menambahkan data tanpa token', function () {
    $response = $this->postJson('/api/sport-equipments', [
        'name' => 'Skipping Rope',
        'sport_type' => 'Fitness',
        'stock' => 25,
    ]);

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Unauthenticated.');

    $this->assertDatabaseCount('sport_equipments', 0);
});

test('8. menambahkan data dengan token', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->postJson('/api/sport-equipments', [
        'name' => 'Skipping Rope',
        'sport_type' => 'Fitness',
        'stock' => 25,
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Skipping Rope')
        ->assertJsonPath('data.sport_type', 'Fitness')
        ->assertJsonPath('data.stock', 25);

    $this->assertDatabaseHas('sport_equipments', [
        'name' => 'Skipping Rope',
        'sport_type' => 'Fitness',
        'stock' => 25,
    ]);
});

test('9. menambahkan data tidak valid dengan token', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->postJson('/api/sport-equipments', [
        'name' => '',
        'sport_type' => 'Fitness',
        'stock' => -5,
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'stock']);

    $this->assertDatabaseCount('sport_equipments', 0);
});

test('10. memperbarui seluruh data dengan token (PUT)', function () {
    Sanctum::actingAs(User::factory()->create());
    $equipment = SportEquipment::create([
        'name' => 'Skipping Rope',
        'sport_type' => 'Fitness',
        'stock' => 25,
    ]);

    $response = $this->putJson('/api/sport-equipments/'.$equipment->id, [
        'name' => 'Skipping Rope Pro',
        'sport_type' => 'Fitness',
        'stock' => 30,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.name', 'Skipping Rope Pro')
        ->assertJsonPath('data.stock', 30);

    $this->assertDatabaseHas('sport_equipments', [
        'id' => $equipment->id,
        'name' => 'Skipping Rope Pro',
        'stock' => 30,
    ]);
});

test('11. memperbarui sebagian data dengan token (PATCH)', function () {
    Sanctum::actingAs(User::factory()->create());
    $equipment = SportEquipment::create([
        'name' => 'Skipping Rope Pro',
        'sport_type' => 'Fitness',
        'stock' => 30,
    ]);

    $response = $this->patchJson('/api/sport-equipments/'.$equipment->id, [
        'stock' => 35,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.name', 'Skipping Rope Pro')
        ->assertJsonPath('data.sport_type', 'Fitness')
        ->assertJsonPath('data.stock', 35);

    $this->assertDatabaseHas('sport_equipments', [
        'id' => $equipment->id,
        'name' => 'Skipping Rope Pro',
        'sport_type' => 'Fitness',
        'stock' => 35,
    ]);
});

test('12. mengakses ID yang tidak tersedia', function () {
    $response = $this->getJson('/api/sport-equipments/99999');

    $response->assertStatus(404)
        ->assertJsonPath('message', 'SportEquipment tidak ditemukan.');
});

test('13. menghapus data dengan token', function () {
    Sanctum::actingAs(User::factory()->create());
    $equipment = SportEquipment::create([
        'name' => 'Skipping Rope Pro',
        'sport_type' => 'Fitness',
        'stock' => 35,
    ]);

    $response = $this->deleteJson('/api/sport-equipments/'.$equipment->id);

    $response->assertStatus(204);
    $this->assertDatabaseMissing('sport_equipments', ['id' => $equipment->id]);
});

test('14. mengakses data yang telah dihapus', function () {
    $equipment = SportEquipment::create([
        'name' => 'Skipping Rope Pro',
        'sport_type' => 'Fitness',
        'stock' => 35,
    ]);
    $equipment->delete();

    $response = $this->getJson('/api/sport-equipments/'.$equipment->id);

    $response->assertStatus(404)
        ->assertJsonPath('message', 'SportEquipment tidak ditemukan.');
});

test('15. mengakses profile dengan token valid', function () {
    $user = User::factory()->create([
        'name' => 'Husnul Munawir',
        'email' => 'husnul@example.com',
    ]);
    Sanctum::actingAs($user);

    $response = $this->getJson('/api/profile');

    $response->assertStatus(200)
        ->assertJsonPath('user.email', 'husnul@example.com')
        ->assertJsonPath('user.name', 'Husnul Munawir');
});

test('16. mengakses profile dengan token palsu', function () {
    $response = $this->withHeader('Authorization', 'Bearer token-palsu-123')
        ->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Unauthenticated.');
});

test('17. logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/logout');

    $response->assertStatus(200)
        ->assertJsonPath('message', 'Logout berhasil.');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('18. mengakses profile menggunakan token setelah logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('auth_token')->plainTextToken;

    $logout = $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/logout');
    $logout->assertStatus(200);
    $this->assertDatabaseCount('personal_access_tokens', 0);

    // Reset auth guard state between requests in the same test.
    $this->app['auth']->forgetGuards();

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/profile');

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Unauthenticated.');
});
