# Note about this Docker env:
# Access the web site: http://localhost:8082
# PhpMyAdmin access: http://localhost:8082/phpmyadmin
# PHP info page: http://localhost:8082/info.php
# Mysql User: uwikicms
# Mysql Passwd: x
# Admin user: admin
# Admin passwd: admin
# Other passwd: see sql/mysql.sql

FROM debian
MAINTAINER Christian Mauduit "ufoot@ufoot.org"
LABEL package="uwikicms" version="2.0.0" org.ufoot.uwikicms.os="debian" description="UWiKiCMS demo server using a standard LAMP (Linux/Apache/MySQL/PHP) listening on port 8082. Homepage https://ufoot.org/software/uwikicms"


ENV DEBIAN_FRONTEND noninteractive
#RUN (apt-get update && apt-get upgrade -y -q && apt-get dist-upgrade -y -q && apt-get -y -q autoclean && apt-get -y -q autoremove)
RUN apt-get update

# typical LAMP install
RUN apt-get install -y -q apache2 mysql-server libapache2-mod-php php-mysql
RUN apt-get install -y -q phpmyadmin
RUN dpkg-reconfigure -plow phpmyadmin
RUN apt-get clean

# set up Apache
COPY 010-uwikicms.conf /etc/apache2/sites-available/010-uwikicms.conf
RUN cd /etc/apache2/sites-enabled && ln -s ../sites-available/010-uwikicms.conf .
RUN cd /etc/apache2/mods-enabled && ln -s ../mods-available/rewrite.load .
RUN ln -s /etc/phpmyadmin/apache.conf /etc/apache2/conf-enabled/phpmyadmin.conf
COPY php.tar.gz /root/php.tar.gz
RUN cd /var/www && tar xzf /root/php.tar.gz && rm -rf /var/www/uwkikicms && mv /var/www/php /var/www/uwikicms
RUN install -d /var/www/uwikicms/_uwikicms/cache
RUN install -d /var/www/uwikicms/_uwikicms/tmp
RUN chmod ug+rwx /var/www/uwikicms/_uwikicms/cache
RUN chmod ug+rwx /var/www/uwikicms/_uwikicms/tmp
RUN chown -R root:www-data /var/www/uwikicms

# set up Mysql, note the clear password, as the MySQL server is sandboxed
# within Docker, revealing this is not that bad, one could typically imagine
# a no-password through UNIX socket connection, but doing this with an exposed
# password represents the same threat and is much easier to handle. Use at your
# own risk anyway, this is not a stronghold, you've been warned.
COPY mysql.sql /root/mysql.sql
COPY dump.sql /root/dump.sql
RUN /etc/init.d/mysql start && mysqladmin create uwikicms && (mysql < /root/mysql.sql uwikicms) && (echo "GRANT SELECT, INSERT, UPDATE, DELETE ON uwikicms.* TO uwikicms IDENTIFIED BY 'x';" | mysql) && (echo "FLUSH PRIVILEGES;" | mysql ) && (echo "SHOW TABLES;" | mysql uwikicms) && (mysql < /root/dump.sql uwikicms) && (echo "SELECT COUNT(content_path) AS content_count FROM uwikicms_content;" | mysql uwikicms) && echo "done" ; sleep 1 ; /etc/init.d/mysql stop

# startup script
RUN install -d /usr/local/bin
COPY lamp.sh /usr/local/bin/lamp.sh

# run server on default port
EXPOSE 8082
ENTRYPOINT /usr/local/bin/lamp.sh


