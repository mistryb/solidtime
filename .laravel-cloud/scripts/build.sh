#!/usr/bin/env bash
# Cloud build command. Comment lines are stripped before it is sent to Cloud.
# composer's post-autoload-dump also publishes the Filament assets into public/.
# Progress bars, audit/funding notices and npm deprecation warnings are turned off so the
# build log only shows real problems. Errors still print and still fail the build.
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress
npm ci --no-audit --no-fund --loglevel=error
npm run build
