Email: team.818x@gmail.com
Password: team@818

Admin (Teacher)
Email: dccord3@gmail.com
Password: (set by the original developer, unknown)
Test User (just seeded)
Email: test@example.com
Password: password

Docker (recommended for Windows)
1. Build and run: docker compose up -d --build
2. Install dependencies and app key happen automatically on first run.
3. Run migrations: docker compose exec app php artisan migrate
4. (Optional) Seed data: docker compose exec app php artisan db:seed
5. Open: http://localhost:8080
