<h1>🔐 Laravel Custom Login (No Scaffolding)</h1>

<p>
  A minimal custom login system built with <strong>Laravel 12</strong> — no starter kits or scaffolding like Breeze or Jetstream.<br>
  Great for beginners who want to understand how authentication works <em>under the hood</em>.
</p>

<hr>

<h2>🖼️ Screenshots</h2>

<p>
  <img src="https://github.com/user-attachments/assets/bf81a636-3e3b-4886-a275-c7daa53b4587" width="100%" alt="Login page">
  <img src="https://github.com/user-attachments/assets/34932cf2-9fd5-423c-ac1b-e7e9a1e49387" width="100%" alt="Login error">
  <img src="https://github.com/user-attachments/assets/c3d3fa74-af0a-4235-a183-eb7872b08ecf" width="100%" alt="Dashboard">
  <img src="https://github.com/user-attachments/assets/ed05af59-cd83-4c94-9f6d-4f60f4fd9ddc" width="100%" alt="Logout">
</p>

<hr>

<h2>🚀 Getting Started</h2>

<p>Follow these steps to clone and run the project locally:</p>

<ol>
  <li><strong>Clone the repository:</strong><br>
    <code>git clone https://github.com/your-username/custom-laravel-login.git</code><br>
    <code>cd custom-laravel-login</code>
  </li>
  <li><strong>Install dependencies:</strong><br>
    <code>composer install</code>
  </li>
  <li><strong>Create environment file:</strong><br>
    <code>cp .env.example .env</code>
  </li>
  <li><strong>Generate application key:</strong><br>
    <code>php artisan key:generate</code>
  </li>
  <li><strong>Set up the database:</strong>
    <ul>
      <li>Create a new database</li>
      <li>Update <code>.env</code> with your credentials:</li>
    </ul>
    <pre>
DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
    </pre>
  </li>
  <li><strong>Run migrations:</strong><br>
    <code>php artisan migrate</code>
  </li>
  <li><strong>Start the development server:</strong><br>
    <code>php artisan serve</code><br>
    Then visit: <a href="http://127.0.0.1:8000" target="_blank">http://127.0.0.1:8000</a>
  </li>
</ol>

<hr>

<h2>👤 Default Test User (Optional)</h2>

<p>If you want to log in right away, create a user using Laravel Tinker:</p>

<pre>
php artisan tinker

use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password123'),
]);
</pre>

<p><strong>Then log in using:</strong></p>
<ul>
  <li>Email: <code>test@example.com</code></li>
  <li>Password: <code>password123</code></li>
</ul>

<hr>

<h2>💡 Why This Project?</h2>

<ul>
  <li>Learn how Laravel authentication works internally</li>
  <li>Build lightweight Laravel apps without scaffolding</li>
  <li>Customize auth logic (multi-auth, roles, etc.)</li>
</ul>
