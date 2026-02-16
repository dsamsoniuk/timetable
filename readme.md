
## TIMETABLE

# Project Symfony 8 Kit 

Very basic symfony 8 kit, allowing to start project with the most importent features.

## Features

* login and register forms
* user panel - edit password,email,username
* basic security csrf
* admin panel - crud user and roles
* community - user can send message
* responsive theme
* basic statics and example charts
* minification assets

Stack technology:

* Symfony 8
* EasyAdmin 4
* Boostrap 5
* webpack
* jquery

## Run server

### Run in docker

```
docker compose up
```

### Run in apache

1. Download for example xampp, wamp or apache.
1. Install on your system composer.
1. Unzip project in directory recomended by server.
1. From console go to project directory and run: `composer run install`
1. Run server with database
1. In project edit file .env.dev or .env.prod and change db data
1. Run project on http://localhost

## Install 

Run in console or in docker container bash

```
docker exec -it php_kit bash
```

```
composer run install
```

# Screens

![screen](screens/screen2.png)
![screen](screens/screen1.png)
![screen](screens/screen3.png)
![screen](screens/screen4.png)
![screen](screens/screen5.png)
