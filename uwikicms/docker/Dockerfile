# Liquid War is a multiplayer wargame
# Copyright (C) 1998-2016 Christian Mauduit
#
# This program is free software; you can redistribute it and/or modify
# it under the terms of the GNU General Public License as published by
# the Free Software Foundation; either version 2 of the License, or
# (at your option) any later version.
#
# This program is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with this program; if not, write to the Free Software
# Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
#
# Liquid War homepage : http://www.ufoot.org/liquidwar/v5
# Contact author      : ufoot@ufoot.org

FROM debian
MAINTAINER Christian Mauduit "ufoot@ufoot.org"
LABEL package="uwikicms" version="2.0.0" org.ufoot.uwikicms.os="debian" description="UWiKiCMS demo server using a standard LAMP (Linux/Apache/MySQL/PHP) listening on port 8082. Homepage https://ufoot.org/software/uwikicms"


ENV DEBIAN_FRONTEND noninteractive
#RUN (apt-get update && apt-get upgrade -y -q && apt-get dist-upgrade -y -q && apt-get -y -q autoclean && apt-get -y -q autoremove)
RUN apt-get update

# typical LAMP install
RUN apt-get install -y -q apache2 mysql-server libapache2-mod-php php-mysql
RUN apt-get clean

# set up Apache
COPY 010-uwikicms.conf /etc/apache2/sites-available/010-uwikicms.conf
RUN cd /etc/apache2/sites-enabled && ln -s ../sites-available/010-uwikicms.conf .
RUN cd /etc/apache2/mods-enabled && ln -s ../mods-available/rewrite.load .
COPY php.tar.gz /root/php.tar.gz
RUN cd /var/www && tar xzf /root/php.tar.gz && rm -rf /var/www/uwkikicms && mv /var/www/php /var/www/uwikicms

# set up Mysql, note the clear password, as the MySQL server is sandboxed
# within Docker, revealing this is not that bad, one could typically imagine
# a no-password through UNIX socket connection, but doing this with an exposed
# password represents the same threat and is much easier to handle. Use at your
# own risk anyway, this is not a stronghold, you've been warned.
COPY mysql.sql /root/mysql.sql
RUN /etc/init.d/mysql start && mysqladmin create uwikicms && (mysql < /root/mysql.sql uwikicms) && (echo "GRANT SELECT, INSERT, UPDATE, DELETE ON uwikicms.* TO uwikicms IDENTIFIED BY 'x';" | mysql) && (echo "FLUSH PRIVILEGES;" | mysql ) && (echo "SHOW TABLES;" | mysql uwikicms) && echo "done" ; sleep 1 ; /etc/init.d/mysql stop

# startup script
RUN install -d /usr/local/bin
COPY lamp.sh /usr/local/bin/lamp.sh

# run server on default port
EXPOSE 8082
ENTRYPOINT /usr/local/bin/lamp.sh


