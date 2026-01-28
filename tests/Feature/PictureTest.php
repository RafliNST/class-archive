<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;
use Database\Seeders\DatabaseSeeder;
use Tests\TestCase;

class PictureTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function testUploadSuccess(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('picture.jpg', 100, 'image/jpeg');

        $this->seed([DatabaseSeeder::class]);
        $this->post('/api/pictures', [
            'image' => $file,
        ], [
            'Authorization' => 'token'
        ])->assertStatus(201)
          ->assertJson([
              'data' => [
                    'uploader' => [
                        'nim' => '2405181095',
                        'full_name' => 'DUMMY',
                        'birth_date' => '31-03-2006',
                    ],
              ],
          ]);
    }
}
