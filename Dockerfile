# Dockerfile pour l'API Symfony Backend
FROM php:8.2-apache

RUN echo 'memory_limit = 512M' >> /usr/local/etc/php/conf.d/docker-php-memlimit.ini

RUN apt-get update && \
    apt-get install -y \
    libzip-dev \
    unzip \
    gnupg \
    curl \
    git \
    wget && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \ 
    curl -sL https://deb.nodesource.com/setup_22.x | bash - && \
    apt-get install -y nodejs

RUN apt-get update && \
    apt-get autoremove && \
    apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install zip

WORKDIR /usr/src/app

# Copier composer.json et composer.lock pour installer les dépendances
COPY composer.json composer.lock ./
RUN composer install --no-scripts --prefer-dist --no-dev \
    && rm -rf "$(composer config cache-dir)" "$(composer config data-dir)"

# Copier le reste de l'application
COPY --chown=www-data:www-data . ./

# Installer Symfony CLI
RUN wget https://get.symfony.com/cli/installer -O - | bash && \
    mv /root/.symfony5/bin/symfony /usr/local/bin/symfony

# Configurer Apache
COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/apache/apache.conf /etc/apache2/conf-available/z-app.conf

RUN a2enmod rewrite remoteip && \
    a2enconf z-app

# Exposer les ports
EXPOSE 80 443

CMD ["apache2-foreground"]
