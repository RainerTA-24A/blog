<?php

use App\Models\Post;
use App\Models\User;

it('redirects guests from post administration to login', function () {
    $this->get(route('admin.posts.index'))
        ->assertRedirect(route('login'));
});

it('lists the newest posts first with twenty posts per page', function () {
    $oldestPost = Post::factory()->create([
        'created_at' => now()->subDays(2),
    ]);

    Post::factory()->count(19)->create([
        'created_at' => now()->subHour(),
    ]);

    $newestPost = Post::factory()->create([
        'created_at' => now(),
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.posts.index'))
        ->assertOk()
        ->assertViewHas('posts', fn ($posts) => $posts->perPage() === 20
            && $posts->count() === 20
            && $posts->getCollection()->first()?->is($newestPost)
            && ! $posts->contains('id', $oldestPost->id));
});

it('shows the newest posts first on the public homepage', function () {
    $oldestPost = Post::factory()->create([
        'created_at' => now()->subDay(),
    ]);

    $newestPost = Post::factory()->create([
        'created_at' => now(),
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas('posts', fn ($posts) => $posts->getCollection()->first()?->is($newestPost)
            && $posts->getCollection()->last()?->is($oldestPost));
});

it('displays a post publicly', function () {
    $post = Post::factory()->create([
        'title' => 'Public post title',
        'body' => 'Public post body',
    ]);

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('Public post title')
        ->assertSee('Public post body');
});

it('renders the create, show, and edit admin pages for authenticated users', function () {
    $post = Post::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('admin.posts.create'))
        ->assertOk()
        ->assertViewIs('admin.posts.create');

    $this->get(route('admin.posts.show', $post))
        ->assertOk()
        ->assertViewIs('admin.posts.show');

    $this->get(route('admin.posts.edit', $post))
        ->assertOk()
        ->assertViewIs('admin.posts.edit');
});

it('stores a post from valid input', function () {
    $response = $this->actingAs(User::factory()->create())
        ->post(route('admin.posts.store'), [
            'title' => 'New post',
            'body' => 'Post body',
        ]);

    $response->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus lisatud');

    $this->assertDatabaseHas('posts', [
        'title' => 'New post',
        'body' => 'Post body',
    ]);
});

it('rejects a post without its required fields', function () {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('admin.posts.create'))
        ->post(route('admin.posts.store'), []);

    $response->assertRedirect(route('admin.posts.create'))
        ->assertInvalid([
            'title' => 'required',
            'body' => 'required',
        ]);

    $this->assertDatabaseCount('posts', 0);
});

it('rejects a title longer than 255 characters', function () {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('admin.posts.create'))
        ->post(route('admin.posts.store'), [
            'title' => str_repeat('x', 256),
            'body' => 'Post body',
        ]);

    $response->assertRedirect(route('admin.posts.create'))
        ->assertInvalid(['title' => '255 characters']);

    $this->assertDatabaseCount('posts', 0);
});

it('updates an existing post from valid input', function () {
    $post = Post::factory()->create([
        'title' => 'Original title',
        'body' => 'Original body',
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->put(route('admin.posts.update', $post), [
            'title' => 'Updated title',
            'body' => 'Updated body',
        ]);

    $response->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus muudetud');

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Updated title',
        'body' => 'Updated body',
    ]);
});

it('rejects an invalid update without changing the post', function () {
    $post = Post::factory()->create([
        'title' => 'Original title',
        'body' => 'Original body',
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->from(route('admin.posts.edit', $post))
        ->put(route('admin.posts.update', $post), [
            'title' => '',
            'body' => '',
        ]);

    $response->assertRedirect(route('admin.posts.edit', $post))
        ->assertInvalid([
            'title' => 'required',
            'body' => 'required',
        ]);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Original title',
        'body' => 'Original body',
    ]);
});

it('deletes a post', function () {
    $post = Post::factory()->create();

    $response = $this->actingAs(User::factory()->create())
        ->delete(route('admin.posts.destroy', $post));

    $response->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('status', 'Postitus kustutatud');

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});
