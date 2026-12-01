FROM php:8.2-apache

# Instalar extensiones necesarias para MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar mod_rewrite en Apache
# Habilitar SSL en Apache
RUN a2enmod rewrite
RUN a2enmod ssl
RUN a2enmod headers

# Establecer directorio de trabajo
WORKDIR /var/www/html/portaldelamor

# Copiar certificados al contenedor
COPY ./storage/certs/portaldelamor.crt /etc/ssl/certs/
COPY ./storage/certs/portaldelamor.key /etc/ssl/private/

# Copiar VirtualHost y habilitarlo
# Habilitar el sitio y deshabilitar el por defecto
# Permisos correctos para el archivo de configuración
COPY ./storage/virtual-host.conf /etc/apache2/sites-available/portaldelamor.conf
RUN a2ensite portaldelamor.conf
RUN a2dissite 000-default.conf
RUN chmod 644 /etc/apache2/sites-available/portaldelamor.conf

# Comando de inicio: ajustar permisos de storage y arrancar Apache
RUN chown -R www-data:www-data /var/www/html/portaldelamor/
RUN find /var/www/html/portaldelamor/ -name '.DS_Store' -exec rm -f {} \;
RUN rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*
CMD ["apache2-foreground"]