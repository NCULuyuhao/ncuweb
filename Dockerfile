FROM php:8.4-cli-alpine
RUN docker-php-ext-install mysqli
WORKDIR /app
COPY 石虎/ /app/
RUN chmod -R a+rX /app
USER www-data
CMD ["php","-S","0.0.0.0:8000"]
