#!/usr/bin/env bash
# Cloud deploy command: runs on every release, against the live database.
php artisan migrate --isolated --force
php artisan optimize
