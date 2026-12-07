<?php

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a received transfer shows the sender email as a credit', function () {
    $sender = User::factory()->create(['email' => 'sender@example.com']);
    $receiver = User::factory()->create(['email' => 'receiver@example.com']);

    Transaction::create([
        'user_id' => $receiver->id,
        'related_user_id' => $sender->id,
        'type' => 'transfer_from',
        'amount' => 25,
        'balance_after' => 25,
    ]);

    $this->actingAs($receiver)
        ->get(route('statement'))
        ->assertOk()
        ->assertSee('Transfer from sender@example.com')
        ->assertSee('Credit');
});
