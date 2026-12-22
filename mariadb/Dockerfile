FROM mariadb:12.3

# 1) pasang NRPE dan plugin dasar (berjalan saat build, ada internet)
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       nagios-nrpe-server monitoring-plugins-basic \
    && rm -rf /var/lib/apt/lists/*

# 2) izinkan Nagios dari subnet backend Nabila_Zakiya
RUN sed -i 's/^allowed_hosts=.*/allowed_hosts=127.0.0.1,172.18.0.0\/16/' /etc/nagios/nrpe.cfg

# 3) skrip start: jalankan NRPE dulu, lalu MariaDB seperti biasa
RUN printf '%s\n' '#!/bin/sh' \
    'mkdir -p /run/nagios' \
    'chown nagios:nagios /run/nagios' \
    '/usr/sbin/nrpe -c /etc/nagios/nrpe.cfg -d' \
    'exec docker-entrypoint.sh "$@"' > /start.sh \
    && chmod +x /start.sh

ENTRYPOINT ["/start.sh"]
CMD ["mariadbd"]