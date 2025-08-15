#!/usr/bin/env bash
set -e

# Si la variable AIVEN_CA_PEM existe, crear el archivo /etc/ssl/certs/ca.pem
if [ -n "$AIVEN_CA_PEM" ]; then
  mkdir -p /etc/ssl/certs
  echo "$AIVEN_CA_PEM" > /etc/ssl/certs/ca.pem
  chmod 644 /etc/ssl/certs/ca.pem
fi

# Lanzar Apache
apache2-foreground
