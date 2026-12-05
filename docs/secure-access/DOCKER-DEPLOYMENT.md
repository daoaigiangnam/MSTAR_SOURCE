# Docker Compose and Deployment Design

## 1. Deployment principles

The initial deployment uses the existing Ubuntu server. Do not assume it has adequate capacity until CPU, RAM, disk IOPS, NIC throughput, Docker version, firewall, and routing to customer sites have been measured.

Only HTTPS portal ingress should be public. MySQL, Redis, internal Control API, and Gateway control ports stay private.

## 2. Services

| Service | Purpose |
|---|---|
| nginx | HTTPS reverse proxy and PHP-FPM FastCGI frontend |
| php-fpm | PHP Control Plane |
| control-api | Internal HTTP API used by Gateways; backed by PHP application |
| worker | Asynchronous jobs |
| mysql | MySQL 8 metadata and ciphertext |
| redis | Queue and ephemeral state |
| web-gateway | Custom isolated browser service |
| ssh-gateway | Custom SSH broker |
| rdp-gateway | Custom RDP broker |

## 3. Compose baseline

This is a topology template. The application Dockerfiles, health checks, production TLS configuration, mTLS certificates, resource limits, secret delivery, and egress policy must be completed before production.

```yaml
name: mtechcare-secure-access

services:
  nginx:
    build:
      context: .
      dockerfile: docker/nginx/Dockerfile
    restart: unless-stopped
    ports:
      - "443:443"
    depends_on:
      - php-fpm
    networks:
      - ingress
      - control

  php-fpm:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    restart: unless-stopped
    environment:
      APP_ENV: production
      DB_HOST: mysql
      DB_NAME: mtechcare_secure_access
      DB_USER: msa_app
      REDIS_HOST: redis
    secrets:
      - db_password
    networks:
      - control
      - data
    read_only: true
    tmpfs:
      - /tmp
    security_opt:
      - no-new-privileges:true

  control-api:
    build:
      context: .
      dockerfile: docker/control-api/Dockerfile
    restart: unless-stopped
    depends_on:
      - php-fpm
    networks:
      - gateway_control
      - control
    # Internal HTTP service only. Protect with mTLS.

  worker:
    build:
      context: .
      dockerfile: docker/worker/Dockerfile
    restart: unless-stopped
    depends_on:
      - mysql
      - redis
    secrets:
      - db_password
    networks:
      - control
      - data

  mysql:
    image: mysql:8.0
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: mtechcare_secure_access
      MYSQL_USER: msa_app
      MYSQL_PASSWORD_FILE: /run/secrets/db_password
      MYSQL_ROOT_PASSWORD_FILE: /run/secrets/db_root_password
    secrets:
      - db_password
      - db_root_password
    volumes:
      - mysql_data:/var/lib/mysql
      - ./docker/mysql/my.cnf:/etc/mysql/conf.d/custom.cnf:ro
    networks:
      - data

  redis:
    image: redis:7-alpine
    restart: unless-stopped
    command: ["redis-server", "/usr/local/etc/redis/redis.conf"]
    volumes:
      - ./docker/redis/redis.conf:/usr/local/etc/redis/redis.conf:ro
      - redis_data:/data
    networks:
      - data

  web-gateway:
    build:
      context: ./gateways/web-gateway
    restart: unless-stopped
    depends_on:
      - control-api
    networks:
      - gateway_control
      - customer_egress

  ssh-gateway:
    build:
      context: ./gateways/ssh-gateway
    restart: unless-stopped
    depends_on:
      - control-api
    networks:
      - gateway_control
      - customer_egress

  rdp-gateway:
    build:
      context: ./gateways/rdp-gateway
    restart: unless-stopped
    depends_on:
      - control-api
    networks:
      - gateway_control
      - customer_egress

networks:
  ingress:
  control:
    internal: true
  data:
    internal: true
  gateway_control:
    internal: true
  customer_egress:

volumes:
  mysql_data:
  redis_data:

secrets:
  db_password:
    file: ./secrets/db_password.txt
  db_root_password:
    file: ./secrets/db_root_password.txt
```

## 4. Important corrections before use

- PHP-FPM speaks FastCGI, not HTTP. Gateways must call a separately configured internal HTTP Control API, not port 9000 directly.
- Compose file secrets are mounted files and are not a complete secret-management solution by themselves. Protect source files with strict host permissions and use an external key custody mechanism for production KEKs.
- Pin image versions and digests; avoid floating tags in production.
- Redis requires ACL/authentication, private network access, and persistence policy appropriate to its role.
- MySQL must use least-privilege accounts, TLS where crossing trust boundaries, backups, and tested recovery.
- Build non-root images and drop Linux capabilities.
- Apply CPU/memory/PID limits and health checks.
- Do not mount Docker socket in application containers.
- Gateway egress requires host firewall and destination allowlists; Docker network membership is not sufficient.
- Do not publish SSH/RDP Gateway control ports publicly unless a separate, reviewed transport design requires it.
- Recordings need encrypted storage, strict retention, access controls, and capacity monitoring.

## 5. Network layout

- Public ingress: HTTPS 443 only.
- Control network: PHP and internal API.
- Data network: MySQL and Redis.
- Gateway-control network: mTLS between Control Plane and Gateways.
- Customer egress: Gateway-only, restricted to approved target hosts/ports.

## 6. Host discovery checklist

Before deployment capture:
- Ubuntu release, kernel, Docker Engine and Compose versions.
- CPU model/core count, RAM, swap.
- Disk type, free space, IOPS, backup destination.
- Public/private IP, NIC speed, firewall rules.
- Existing port conflicts and reverse proxy.
- Customer VPN routes and site-to-site network segmentation.
- TLS certificate and DNS plan.
