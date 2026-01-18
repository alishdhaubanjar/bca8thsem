<?php
require_once __DIR__ . '/../supabase.php';

function print_resp($label, $res) {
    echo "--- $label ---\n";
    if (isset($res['error'])) {
        echo "cURL error: " . $res['error'] . "\n";
        return;
    }
    echo "HTTP status: " . ($res['status'] ?? 'n/a') . "\n";
    echo "Body: \n";
    if (is_array($res['body'])) echo json_encode($res['body'], JSON_PRETTY_PRINT) . "\n";
    else echo ($res['raw'] ?? print_r($res, true)) . "\n";
}

function exists_user($email) {
    $r = supabase_get('users', 'email=eq.' . urlencode($email));
    if (isset($r['error'])) return false;
    return isset($r['body']) && count($r['body']) > 0;
}

function exists_book_by_isbn($isbn) {
    if (!$isbn) return false;
    $r = supabase_get('books', 'isbn=eq.' . urlencode($isbn));
    if (isset($r['error'])) return false;
    return isset($r['body']) && count($r['body']) > 0;
}

function seed() {
    echo "Starting seed...\n";

    $admin = [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => password_hash('Admin@123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ];

    if (exists_user($admin['email'])) {
        echo "Admin user already exists (skipping): {$admin['email']}\n";
    } else {
        $res = supabase_post('users', $admin);
        print_resp('Create admin', $res);
    }

    $student = [
        'name' => 'Student User',
        'email' => 'student@example.com',
        'password' => password_hash('Student@123', PASSWORD_DEFAULT),
        'role' => 'student',
        'student_id' => 'STU2025001',
        'department' => 'Computer Science'
    ];

    if (exists_user($student['email'])) {
        echo "Student user already exists (skipping): {$student['email']}\n";
    } else {
        $res = supabase_post('users', $student);
        print_resp('Create student', $res);
    }

    $books = [
        [
            'title' => 'Introduction to Algorithms',
            'author' => 'Thomas H. Cormen',
            'isbn' => '9780262033848',
            'publisher' => 'MIT Press',
            'year' => 2009,
            'category' => 'Computer Science',
            'total_count' => 5,
            'available_count' => 3,
            'description' => 'Comprehensive introduction to algorithms and data structures'
        ],
        [
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'isbn' => '9780132350884',
            'publisher' => 'Prentice Hall',
            'year' => 2008,
            'category' => 'Computer Science',
            'total_count' => 3,
            'available_count' => 1,
            'description' => 'A handbook of agile software craftsmanship'
        ],
        [
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'isbn' => '9780743273565',
            'publisher' => 'Scribner',
            'year' => 2004,
            'category' => 'Literature',
            'total_count' => 4,
            'available_count' => 4,
            'description' => 'Classic American novel set in the Jazz Age'
        ]
    ];

    foreach ($books as $b) {
        if (!empty($b['isbn']) && exists_book_by_isbn($b['isbn'])) {
            echo "Book exists (skipping): " . $b['title'] . " (isbn: " . $b['isbn'] . ")\n";
            continue;
        }
        $res = supabase_post('books', $b);
        print_resp('Create book: ' . $b['title'], $res);
    }

    echo "Seed finished. Check Supabase tables for changes.\n";
}

seed();
