<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Berita;
 
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);
 
        $category = Category::create(['name' => 'Teknologi']);
 
        Berita::create([
            'title' => 'Berita Teknologi Terbaru',
            'slug' => 'berita-teknologi-terbaru',
            'content' => 'Ini adalah berita teknologi...',
            'image' => 'news1.jpg',
            'user_id' => $admin->id,
            'category_id' => $category->id
        ]);
    }
}
