# SmOps - Service Management Operations

SmOps is a Laravel-based platform designed to help service-based businesses manage clients, locations, and invoicing efficiently.

---

## 🚀 Getting Started - Project Setup Guide

These instructions will get you a copy of the project up and running on your local machine for development and testing purposes.

---

## 🛠 Prerequisites

- **Docker** and **Docker Compose** installed
- **Node.js** and **npm** installed
- Laravel 12 supported PHP version (8.2+)
- Git installed

---

## 📦 Installation

1. **Clone the repository**

```bash
git clone <repository-url>
cd smops
```

2. **Copy `.env` file**

```bash
cp .env.example .env
```

3. **Configure `.env` database credentials** (already set by default for Docker):

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=smos
DB_USERNAME=root
DB_PASSWORD=root
```

4. **Start Docker containers**

```bash
docker compose up -d
```

5. **Install PHP dependencies**

```bash
docker compose exec app composer install
```

6. **Generate application key**

```bash
docker compose exec app php artisan key:generate
```

7. **Run migrations**

```bash
docker compose exec app php artisan migrate
```

8. **(Optional) Seed the database**

```bash
docker compose exec app php artisan db:seed
```

9. **Install and build front-end assets**

```bash
npm install
npm run dev
```

> You may also use `npm run build` for production assets.

---

## 🧪 Testing

```bash
docker compose exec app php artisan test
```

---

## 📤 Deployment

To deploy this project in production:

- Use a production-ready web server (e.g., Nginx or Apache)
- Run `php artisan config:cache`, `route:cache`, and `view:cache`
- Build front-end assets using `npm run build`
- Use a production-grade database
- Enable HTTPS and optimize Docker setup for production

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/your-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/your-feature`)
5. Create a new Pull Request

---

## 📄 License

This project is open-sourced under the MIT license.

---

## 👨‍💻 Maintained by

[Abin Rimal](https://www.linkedin.com/in/abinrimal/) - [abinrimal7@gmail.com](mailto:abinrimal7@gmail.com)

