FROM dannypas00/php-fpm:8.5
ADD .docker/local/xdebug.ini /usr/local/etc/php/conf.d/zz_xdebug.ini

USER root

RUN set -eux; apk add jpegoptim optipng pngquant gifsicle libavif-apps; npm install -g svgo

USER 1000
