<?php

namespace Tests\Feature;

use App\Models\Type;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DictionaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_contributor_can_add_word_and_translation_and_everyone_can_read_them(): void
    {
        User::create(['name' => 'Ed', 'email' => 'ed@example.com', 'password' => Hash::make('secret123'), 'token' => 'tok']);
        $this->seed(\Database\Seeders\TypesSeeder::class);
        $type = Type::find(2);

        $this->getJson('/api/types')->assertOk()->assertJsonFragment(['abbrev' => 'nm']);

        $wordId = $this->withToken('tok')->postJson('/api/words', [
            'word' => 'mwana',
            'categorie' => 'tabwa',
            'type_id' => $type->id,
            'translation' => 'enfant',
        ])->assertOk()->json('data.word.id');

        $this->withToken('tok')->postJson('/api/translations', [
            'word_id' => $wordId,
            'type_id' => $type->id,
            'translation' => 'petit',
        ])->assertOk();

        $this->getJson('/api/words')->assertOk()->assertJsonFragment(['word' => 'mwana']);
        $this->getJson("/api/words/{$wordId}")->assertOk()->assertJsonFragment(['translation' => 'enfant']);
    }
}
