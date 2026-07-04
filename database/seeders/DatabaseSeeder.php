<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application with demo data.
     * Run:  php artisan db:seed
     */
    public function run(): void
    {
        // ── Accounts ─────────────────────────────────────────────────────────

        $admin = User::firstOrCreate(
            ['email' => 'admin@library.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $librarian = User::firstOrCreate(
            ['email' => 'librarian@library.com'],
            ['name' => 'Jane Librarian', 'password' => Hash::make('password'), 'role' => 'librarian']
        );

        $student = User::firstOrCreate(
            ['email' => 'student@library.com'],
            ['name' => 'John Student', 'password' => Hash::make('password'), 'role' => 'student']
        );

        // ── Categories ────────────────────────────────────────────────────────

        $categories = [
            ['name' => 'Computer Science',  'description' => 'Programming, algorithms, software engineering'],
            ['name' => 'Mathematics',        'description' => 'Pure and applied mathematics'],
            ['name' => 'Physics',            'description' => 'Classical and modern physics'],
            ['name' => 'Biology',            'description' => 'Life sciences and ecology'],
            ['name' => 'Literature',         'description' => 'Fiction, poetry and literary criticism'],
            ['name' => 'History',            'description' => 'World history and civilizations'],
            ['name' => 'Economics',          'description' => 'Micro and macroeconomics'],
            ['name' => 'Engineering',        'description' => 'Mechanical, civil and electrical engineering'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        $cs   = Category::where('name', 'Computer Science')->first();
        $math = Category::where('name', 'Mathematics')->first();
        $phys = Category::where('name', 'Physics')->first();
        $bio  = Category::where('name', 'Biology')->first();
        $lit  = Category::where('name', 'Literature')->first();

        // ── Sample Books ─────────────────────────────────────────────────────

        $books = [
            [
                'title'          => 'Introduction to Algorithms',
                'author'         => 'Cormen, Leiserson, Rivest & Stein',
                'description'    => 'The definitive reference for algorithm design and analysis, covering sorting, searching, graph algorithms and more.',
                'keywords'       => 'algorithms, data structures, sorting, searching, graph, complexity, big-o',
                'category_id'    => $cs->id,
                'published_year' => 2022,
            ],
            [
                'title'          => 'Clean Code',
                'author'         => 'Robert C. Martin',
                'description'    => 'A handbook of agile software craftsmanship. Teaches how to write clean, maintainable, professional code.',
                'keywords'       => 'clean code, refactoring, software engineering, best practices, design patterns',
                'category_id'    => $cs->id,
                'published_year' => 2008,
            ],
            [
                'title'          => 'Calculus: Early Transcendentals',
                'author'         => 'James Stewart',
                'description'    => 'A comprehensive textbook covering differential and integral calculus with real-world applications.',
                'keywords'       => 'calculus, differentiation, integration, limits, derivatives, mathematics',
                'category_id'    => $math->id,
                'published_year' => 2020,
            ],
            [
                'title'          => 'Linear Algebra and Its Applications',
                'author'         => 'Gilbert Strang',
                'description'    => 'Essential linear algebra concepts including matrices, vector spaces, eigenvalues and transformations.',
                'keywords'       => 'linear algebra, matrices, vectors, eigenvalues, transformations, mathematics',
                'category_id'    => $math->id,
                'published_year' => 2023,
            ],
            [
                'title'          => 'A Brief History of Time',
                'author'         => 'Stephen Hawking',
                'description'    => 'A landmark volume in science writing exploring the nature of time, black holes, and the origin of the universe.',
                'keywords'       => 'physics, cosmology, black holes, time, space, universe, quantum mechanics',
                'category_id'    => $phys->id,
                'published_year' => 1998,
            ],
            [
                'title'          => 'The Selfish Gene',
                'author'         => 'Richard Dawkins',
                'description'    => 'A revolutionary book explaining evolution from the gene\'s point of view, introducing the concept of the meme.',
                'keywords'       => 'biology, evolution, genetics, natural selection, genes, meme',
                'category_id'    => $bio->id,
                'published_year' => 2016,
            ],
            [
                'title'          => 'To Kill a Mockingbird',
                'author'         => 'Harper Lee',
                'description'    => 'A Pulitzer Prize-winning novel about racial injustice and moral growth in the American South.',
                'keywords'       => 'fiction, novel, justice, racism, moral, classic literature, american',
                'category_id'    => $lit->id,
                'published_year' => 1960,
            ],
            [
                'title'          => 'Deep Learning',
                'author'         => 'Goodfellow, Bengio & Courville',
                'description'    => 'The definitive textbook on deep learning, neural networks and artificial intelligence fundamentals.',
                'keywords'       => 'deep learning, neural networks, AI, machine learning, artificial intelligence, computer science',
                'category_id'    => $cs->id,
                'published_year' => 2016,
            ],
        ];

        foreach ($books as $bookData) {
            Book::firstOrCreate(
                ['title' => $bookData['title'], 'author' => $bookData['author']],
                array_merge($bookData, ['uploaded_by' => $librarian->id])
            );
        }

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',     'admin@library.com',     'password'],
                ['Librarian', 'librarian@library.com', 'password'],
                ['Student',   'student@library.com',   'password'],
            ]
        );
    }
}
