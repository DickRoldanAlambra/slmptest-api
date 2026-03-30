<?php

namespace App\Console\Commands;

use App\Models\Album;
use App\Models\Comment;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('app:fetch-json-placeholder-data')]
#[Description('Get POST')]
class FetchJsonPlaceholderData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching data...');

        // USERS
        $users = Http::get('https://jsonplaceholder.typicode.com/users')->json();

        foreach ($users as $user) {
            User::updateOrCreate(
                [
                    'name' => $user['name'],
                    'username' => $user['username'],
                    'password' => bcrypt('password'), // Set a default password
                    'email' => $user['email'],
                    'street' => $user['address']['street'],
                    'suite' => $user['address']['suite'],
                    'city' => $user['address']['city'],
                    'zipcode' => $user['address']['zipcode'],
                    'lat' => $user['address']['geo']['lat'],
                    'lng' => $user['address']['geo']['lng'],
                    'phone' => $user['phone'],
                    'website' => $user['website'],
                    'company_name' => $user['company']['name'],
                    'company_catch_phrase' => $user['company']['catchPhrase'],
                    'company_bs' => $user['company']['bs'],
                ]
            );
        }

        // POSTS
        $posts = Http::get('https://jsonplaceholder.typicode.com/posts')->json();

        foreach ($posts as $post) {
            Post::updateOrCreate(
                [
                    'title' => $post['title'],
                    'body' => $post['body'],
                    'user_id' => $post['userId'],
                ]
            );
        }

        // COMMENTS
        $comments = Http::get('https://jsonplaceholder.typicode.com/comments')->json();

        foreach ($comments as $comment) {
            Comment::updateOrCreate(
                [
                    'post_id' => $comment['postId'],
                    'name' => $comment['name'],
                    'email' => $comment['email'],
                    'body' => $comment['body'],
                ]
            );
        }

        // ALBUMS
        $albums = Http::get('https://jsonplaceholder.typicode.com/albums')->json();

        foreach ($albums as $album) {
            Album::updateOrCreate(
                [
                    'title' => $album['title'],
                    'user_id' => $album['userId'],
                ]
            );
        }

        // PHOTOS
        $photos = Http::get('https://jsonplaceholder.typicode.com/photos')->json();

        foreach ($photos as $photo) {
            Photo::updateOrCreate(
                [
                    'title' => $photo['title'],
                    'url' => $photo['url'],
                    'thumbnail_url' => $photo['thumbnailUrl'],
                    'album_id' => $photo['albumId'],
                ]
            );
        }

        // TODOS
        $todos = Http::get('https://jsonplaceholder.typicode.com/todos')->json();

        foreach ($todos as $todo) {
            Todo::updateOrCreate(
                [
                    'title' => $todo['title'],
                    'completed' => $todo['completed'],
                    'user_id' => $todo['userId'],
                ]
            );
        }

        $this->info('Data imported successfully!');
    }
}
