<?php

use App\Models\User;

test('users are redirected to their role panel from the shared dashboard', function (string $factoryState, string $expectedRoute) {
    $user = User::factory()->{$factoryState}()->create();

    $this
        ->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route($expectedRoute));
})->with([
    'admin' => ['admin', 'admin.dashboard'],
    'cashier' => ['cashier', 'cashier.dashboard'],
    'customer' => ['customer', 'customer.dashboard'],
]);

test('role panels are visible to the matching role only', function (string $factoryState, string $routeName, string $heading) {
    $user = User::factory()->{$factoryState}()->create();

    $this
        ->actingAs($user)
        ->get(route($routeName))
        ->assertOk()
        ->assertSee($heading);
})->with([
    'admin panel' => ['admin', 'admin.dashboard', 'Admin Dashboard'],
    'cashier panel' => ['cashier', 'cashier.dashboard', 'Cashier Dashboard'],
    'customer panel' => ['customer', 'customer.dashboard', 'My Dashboard'],
]);

test('users cannot access another role panel', function (string $factoryState, string $routeName) {
    $user = User::factory()->{$factoryState}()->create();

    $this
        ->actingAs($user)
        ->get(route($routeName))
        ->assertForbidden();
})->with([
    'customer cannot access admin' => ['customer', 'admin.dashboard'],
    'customer cannot access cashier' => ['customer', 'cashier.dashboard'],
    'cashier cannot access admin' => ['cashier', 'admin.dashboard'],
    'cashier cannot access customer' => ['cashier', 'customer.dashboard'],
    'admin cannot access cashier' => ['admin', 'cashier.dashboard'],
    'admin cannot access customer' => ['admin', 'customer.dashboard'],
]);
