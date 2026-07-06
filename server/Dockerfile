# 基础镜像
FROM php:8.1-fpm-alpine

# 系统依赖
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    mysql-client

# PHP 扩展
RUN docker-php-ext-install pdo pdo_mysql mbstring zip bcmath

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 工作目录
WORKDIR /var/www/html

# 复制代码
COPY . /var/www/html

# 安装依赖
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/runtime

EXPOSE 9000

CMD ["php-fpm"]
