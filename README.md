## Loyihani ishga tushirish

1. **Repozitoriyni klonlash.**
2. **.env ni nusxalash:**

```bash
  cp .env.example .env
```

3. **Docker ni ishga tushirish:**

```bash
  docker-compose up -d --build
```

4. **Qo'shilishlarni o'rnatish va migratsiyalarni ishga tushirish:**

```bash
  docker exec -it laravel-app composer install
  docker exec -it laravel-app php artisan key:generate
  docker exec -it laravel-app php artisan migrate --seed
```

5. **Sinovlarni ishga tushirish:**

```bash
  docker exec -it laravel-app php artisan test
```

---
