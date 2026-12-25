#!/bin/sh
set -eu

# Migrations are never run here: the deploy runtime rejects a release that changes the schema.
if [ "$1" = frankenphp ]; then
    php artisan optimize

    # The deploy runtime replaces only this container, so the scheduler lives in it.
    (while true; do php artisan schedule:work --whisper || true; sleep 5; done) &
fi

exec "$@"
