<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function testLoginSuccess(): void
    {
        $this->seed([DatabaseSeeder::class]);
        $this->post('/api/users/login', [
            'username' => '2405181085',
            'password' => '854305',
        ])->assertStatus(200)
          ->assertJson([
              'data' => [
                    'nim' => '2405181085',
                    'full_name' => 'Rafli Al Ghifari Nasution',
                    'birth_date' => '31-03-2006',
              ],
          ]);
    }

    public function testLoginPasswordIncorect(): void
    {
        $this->seed([DatabaseSeeder::class]);
        $this->post('/api/users/login', [
            'username' => '2405181085',
            'password' => '32332',
        ])->assertStatus(404)
          ->assertJson([
              'errors' => [
                    'message' => ['username or password is incorrect'],
              ],
          ]);
    }

    public function testLoginNotEligible(): void
    {
        $this->seed([DatabaseSeeder::class]);
        $this->post('/api/users/login', [
            'username' => '123456789',
            'password' => '32332',
        ])->assertStatus(403)
          ->assertJson([
              'errors' => [
                    'message' => ['forbidden access'],
              ],
          ]);
    }
}
