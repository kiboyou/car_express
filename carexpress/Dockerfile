# Ã‰tape 1 : Utiliser une image officielle de PHP avec Apache (version slim pour rÃ©duire la taille)
FROM php:8.2-apache

# Ã‰tape 2 : Installer les extensions PHP nÃ©cessaires
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring zip \
    && rm -rf /var/lib/apt/lists/*

# Ã‰tape 3 : Installer Composer depuis une image officielle Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer


# Ã‰tape 5 : Configurer les permissions pour Laravel
WORKDIR /var/www/html
COPY . /var/www/html
#RUN chown -R laraveluser:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
#    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Ã‰tape 6 : Activer le module Apache mod_rewrite
RUN a2enmod rewrite

# Ã‰tape 7 : Copier la configuration Apache personnalisÃ©e
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Ã‰tape 8 : Exposer le port 80 (Ã  ajuster si nÃ©cessaire)
EXPOSE 80

# Ã‰tape 10 : Commande de dÃ©marrage
CMD ["apache2-foreground"]
