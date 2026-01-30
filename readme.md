# Project timetable

Stack technology:

* Symfony 8
* EasyAdmin 4

## Install (from docker)

Run containers

```
docker compose up
```

Run migrations

```
php bin/console doctrine:migrations:migrate
```

Run fixtures (optional)

```
php bin/console doctrine:fixtures:load
```

