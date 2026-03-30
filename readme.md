# Лабораторная работа №5: Запуск сайта в контейнере

## Цель работы

Выполнив данную работу студент сможет подготовить образ контейнера для запуска веб-сайта на базе Apache HTTP Server + PHP (mod_php) + MariaDB.  

## Задание

Создать Dockerfile для сборки образа контейнера, который будет содержать веб-сайт на базе Apache HTTP Server + PHP (mod_php) + MariaDB. База данных MariaDB должна храниться в монтируемом томе. Сервер должен быть доступен по порту 8000.  
Установить сайт WordPress. Проверить работоспособность сайта.

## Ход работы

### Извлечение конфигурационных файлов apache2, php, mariadb из контейнера

Первым шагом стало создание папки `files`, в которой были созданы 3 подпапки: `apache2`, `php`, `mariadb`.

Затем был создан `Dockerfile` с содержимым:

```bash
# create from debian image
FROM debian:latest

# install apache2, php, mod_php for apache2, php-mysql and mariadb
RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server && \
    apt-get clean
```

Этот файл создает образ на основе Debian с установленным веб-сервером Apache и языком программирования PHP. В дополнение к этому загружается сервер баз данных MariaDB и очищается кэш менеджера пакетов.

Далее был построен образ контейнера `apache2-php-mariadb` с помощью команды `docker build -t apache2-php-mariadb .`.

![pic](images/building_image.png)

Затем был создан и запущен контейнер `apache2-php-mariadb` в фоновом режиме командой `docker run -d --name apache2-php-mariadb apache2-php-mariadb bash`.

![pic](images/running_container.png)

Были скопированы из контейнера файлы конфигурации `apache2`, `php`, `mariadb` в папку `files/` на компьютере. Для этого, в контексте проекта, были выполнены команды:  
```bash
docker cp apache2-php-mariadb:/etc/apache2/sites-available/000-default.conf files/apache2/
docker cp apache2-php-mariadb:/etc/apache2/apache2.conf files/apache2/
docker cp apache2-php-mariadb:/etc/php/8.2/apache2/php.ini files/php/
docker cp apache2-php-mariadb:/etc/mysql/mariadb.conf.d/50-server.cnf files/mariadb/
```

Сперва не получалось скопировать файлы конфигурации `php`, так как система не могла найти нужный файл. После этого мной была предпринята попытка скопировать всю папку `php` и выяснилось, что версия `php` была `8.4`, а не `8.2`, а из этого вытекает то, что путь был указан неверно. После удаления папки `php` и выполнения команды `docker cp apache2-php-mariadb:/etc/php/8.4/apache2/php.ini files/php/` файл конфигурации был скопированыи успешно.

![pic](images/php_cp_error.png)

![pic](images/php_cp_succes.png)

После выполнения команд, я проверил наличие файлов конфигурации командой `tree -F files`.

![pic](images/tree_files.png)

Затем  контейнер `apache2-php-mariadb` был удален командой `docker rm -f apache2-php-mariadb`. Флаг `-f` принудительно останавливает работающий контейнер перед удалением.

![pic](images/rm_cont.png)

### Настройка конфигурационных файлов

#### Конфигурационный файл apache2

Был открыт файл `files/apache2/000-default.conf`, для замены строки `#ServerName www.example.com` на `ServerName localhost`.

Cтрока `ServerAdmin webmaster@localhost` была заменена на `ServerAdmin balevvadim123@gmail.com`. Это адрес админа, куда будут отправляться технические уведомления.

После строки `DocumentRoot /var/www/html` была добавлена строка `DirectoryIndex index.php index.html`. Эта директива указывает веб-серверу Apache, какой файл открывать по умолчанию при обращении к папке сайта. Сначала сервер ищет `index.php`, и если его нет, то загружает `index.html`.

![pic](images/apache_default_conf.png)

В конце файла `files/apache2/apache2.conf` была добавлена строка `ServerName localhost`.

![pic](images/apache2_conf.png)

#### Конфигурационный файл php

Был открыт конфигурационный файл `files/php/php.ini`, строка `;error_log = php_errors.log` была заменена на `error_log = /var/log/php_errors.log`.

Параметры `memory_limit`, `upload_max_filesize`, `post_max_size` и `max_execution_time` были настроены следующим образом:

```conf
memory_limit = 128M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 120
```

![pic](images/memory_limit.png)  

![pic](images/upload_max_filesize.png)  

![pic](images/post_max_size.png)  

![pic](images/max_execution_time.png)

#### Конфигурационный файл mariadb

После сохранения изменений в этом файле был открыт другой файл: `files/mariadb/50-server.cnf`, где была раскомментирована строка `log_error = /var/log/mysql/error.log`.

![pic](images/log_error_mariadb.png)

### Создание скрипта запуска

**В папке `files`  была создана папка `supervisor` и файл `supervisord.conf` со следующим содержимым:**

```conf
[supervisord]
nodaemon=true
logfile=/dev/null
user=root
```  
Этот фрагмент конфигурации запускает `supervisord` без ухода в фон от имени `root` и отключает запись логов в файл.

```conf
[program:apache2]
command=/usr/sbin/apache2ctl -D FOREGROUND
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=root
```  
Эта конфигурация предписывает `supervisord` автоматически запускать и перезапускать `Apache2` в фоновом режиме до трех попыток при сбое, выводя ошибки в стандартный поток `stderr`.

```conf
[program:mariadb]
command=/usr/sbin/mariadbd --user=mysql
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=mysql
```  
Этот блок настраивает автоматический запуск и перезапуск сервера `MariaDB` от имени пользователя `mysql` с перенаправлением ошибок в стандартный поток вывода.

![pic](images/supervisor.png)

### Создание Dockerfile

В `Dockerfile` были добавлены следующие строки:

Монтирование томов  
![pic](images/volume.png)

В инструкции `RUN ...` была добавлена установка пакета `supervisor`  
![pic](images/adding_supervisor_package.png)

После инструкции `RUN ...` добавлено копирование и распаковка сайта `WordPress`  
![pic](images/add_wordpress.png)

*(В действительности эта инструкция не выполняет распаковку, так что архив был позже распакован вручную с помощью `tar`.)*

После копирования файлов `WordPress` добавлено копирование конфигурационных файлов `apache2`, `php`, `mariadb`, а также скрипта запуска  
![pic](images/copy_conf.png)

Для функционирования `Mariadb` была создана папка `/var/run/mysqld` и установлены на неё права  
![pic](images/creating_dir_mariadb.png)

Открыт порт 80 и добавлена команда запуска `supervisord`  
![pic](images/running_supervisor.png)

Собран образ контейнера с именем `apache2-php-mariadb`.  
```bash
docker build -t apache2-php-mariadb .
```

![pic](images/building_image.png)

Запуск контейнера `apache2-php-mariadb` из одноименного образа.  
```bash
docker run -d --name apache2-php-mariadb -p 8000:80 apache2-php-mariadb
```

![pic](images/running_container.png)

Проверка на наличие сайта WordPress в папке /var/www/html/.
```bash
docker exec apache2-php-mariadb ls -la /var/www/html/
```

![pic](images/ls_directory.png)

Проверьте изменения конфигурационного файла apache2.  
```bash
docker exec apache2-php-mariadb cat /etc/apache2/sites-available/000-default.conf
```

![pic](images/check_wordpress_conf.png)

### Создание базы данных и пользователя

Создана база данных `wordpress` и пользователь `wordpress` с паролем `wordpress` в контейнере `apache2-php-mariadb`.

![pic](images/creating_db_wordpress.png)

### Создание файла конфигурации WordPress

В браузере был открыт сайт `WordPress` по адресу `http://localhost/` и указаны параметры подключения к базе данных.

![pic](images/wordpress_login.png)

Был создан файл `wp-config.php` в директории `files`. Затем туда было скопировано содержимое файла конфигурации.

![pic](images/wp_config.png)

### Запуск и тестирование

Пересоберан образ контейнера с именем `apache2-php-mariadb`.

Для того, чтобы изменения вступили в силу нужно сперва удалить старый контейнер, а затем создать новый контейнер `apache2-php-mariadb` на базе обновленного образа `apache2-php-mariadb`.

После обновления страницы `http://localhost:8000/` нас встречает страница установки Wordpress. Для выполнения следующего шага нужно было зарегистрироваться.

![pic](images/wordpress_install.png)

Теперь нужно войти в систему, используя в качестве логина `username` или почту и, введя пароль, заданный в предыдущем шаге.

![pic](images/wp_login_success.png)

После входа появилась панель управления (Dashboard) успешно установленного и работающего сайта WordPress, что подтверждает корректную настройку всех компонентов стека в контейнере.

![pic](images/wp_login_success1.png)

### Ответы на вопросы

**1. Какие файлы конфигурации были изменены?**  
Были изменены файлы конфигурации Apache, PHP, MariaDB и создан новый файл конфигурации WordPress.

**2. За что отвечает инструкция DirectoryIndex в файле конфигурации apache2?**  
Инструкция `DirectoryIndex` определяет приоритетный список файлов, которые веб-сервер автоматически открывает при обращении к папке сайта.

**3. Зачем нужен файл wp-config.php?**  
Файл `wp-config.php` содержит важные настройки подключения WordPress к базе данных и уникальные ключи безопасности для работы сайта.

**4. За что отвечает параметр post_max_size в файле конфигурации php?**  
Параметр `post_max_size` ограничивает максимальный общий размер данных, которые могут быть переданы серверу через POST-запрос.

**5. Укажите, на ваш взгляд, какие недостатки есть в созданном образе контейнера?**  
1. База данных хранится внутри контейнера, поэтому при его удалении вся информация о сайте и пользователях будет безвозвратно утеряна, если не использовать внешние тома.
2. Пароли и имена пользователей базы данных хранятся в открытом виде внутри файла `wp-config.php`, который копируется в образ, что делает их доступными любому, у кого есть доступ к файлам контейнера.

## Выводы

В ходе работы был успешно собран Docker-образ, объединяющий веб-сервер **Apache**, интерпретатор **PHP** и СУБД **MariaDB** для развертывания сайта **WordPress**. Были освоены навыки извлечения и редактирования конфигурационных файлов, а также настройки взаимодействия между компонентами стека внутри контейнера. Финальное тестирование подтвердило корректность сборки: сайт доступен по порту 8000, подключение к базе данных установлено, а панель управления **WordPress** функционирует без ошибок.