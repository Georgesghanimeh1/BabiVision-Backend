<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        $this->info('Users');
        dd($users);

        // $new_user= new User();
        // $new_user->name = 'Georges';
        // $new_user->email = 'georgesghanimeh4@gmail.com';
        // $new_user->password = 'Ew12ew12';

        // $new_user->save();
        // $this->info('User Created');
    }
}
