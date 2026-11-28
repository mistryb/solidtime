#!/usr/bin/env bash
# Cloud build command. Comment lines are stripped before it is sent to Cloud.
# composer's post-autoload-dump also publishes the Filament assets into public/.
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
npm ci
npm run build
