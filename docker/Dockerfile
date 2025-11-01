FROM php:8.4-apache-bookworm

RUN a2enmod rewrite
COPY ./docker/virtualhost.conf /etc/apache2/sites-available/000-default.conf