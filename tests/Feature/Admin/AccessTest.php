<?php

use App\Models\User;

test('guests are redirected from the admin area', function (): void {
    $this->get('/admin/categories')->assertRedirect('/login');
});

test('non admin users cannot access the admin area', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin/categories')->assertForbidden();
});

test('admin users can access the admin area', function (): void {
    $this->actingAs(adminUser())->get('/admin/categories')->assertOk();
});
