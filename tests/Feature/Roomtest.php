<?php

use App\Models\User;
use App\Models\Salle;
use Illuminate\Foundation\Testing\RefreshDatabase;


test('administrateur peut consulter la liste des salles fermées', function () {
    $admin = User::factory()->admin()->create();
    $salle = Salle::factory()->create();

    $response = $this->actingAs($admin)->get(route('admin.closed-rooms'));
    
   $response->assertOk();
    
});

test('administrateur_peut_fermer_une_salle_en_indiquant_un_motif', function () {
    $admin = User::factory()->admin()->create();
    $salle = Salle::factory()->create();

    $response = $this->actingAs($admin)->get(route('closed-rooms' , $salle), [
        'id' => $salle->id,
        'room' => 'Amphi A',
        'reason' => 'Travaux de rénovation',
    ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas( 'salle' , [
        'id' => $salle->id,
        'room' => 'Amphi A',
        'reason' => 'Travaux de rénovation',
    ]);
    
});

test('un professeur ne peux pas programmer un cours dans une salle fermée.', function () {
    $professor = User::factory()->professor()->create();

   $response = $this->actingAs($professor)->get(route('admin.closed-rooms'));
    
   $response->assertForbidden();
    $this
    
    
});