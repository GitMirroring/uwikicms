#/bin/sh

check_pwd() {
if test -f Dockerfile && test -d ../docker ; then
    true
else
    echo "can't find Dockerfile"
    exit 1
fi
}

check_pwd
cd .. && ./configure --siteurl=http://localhost:8082 --htprefix="" && cd docker
check_pwd
rm -rf php && cp -r ../php . && cp info.php php/info.php && tar czf php.tar.gz php && rm -rf php
cp ../sql/mysql.sql .
docker build -t ufoot/uwikicms .

