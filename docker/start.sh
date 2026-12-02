#!/bin/sh
set -eu

mkdir -p storage/fotos storage/entregas
chown www-data:www-data storage storage/fotos storage/entregas
chmod u+rwx storage storage/fotos storage/entregas
su -s /bin/sh www-data -c 'php app/init.php'
if [ "${DEMO_SEED:-0}" = 1 ]; then
    su -s /bin/sh www-data -c 'php app/demo.php'
fi
exec apache2-foreground
