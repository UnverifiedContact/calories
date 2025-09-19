#!/bin/sh

# setup-vendor.sh
# This script sets up vendor/ from vendor.tar.gz

ARCHIVE="vendor.tar.gz"

# Check if archive exists
if [ ! -f "$ARCHIVE" ]; then
    echo "Error: $ARCHIVE not found. Please provide it."
    exit 1
fi

# Remove old vendor folder if it exists
[ -d "vendor" ] && rm -rf vendor

# Extract the archive
tar -xzf "$ARCHIVE"

# Regenerate Composer autoload
composer dump-autoload

# Clear Laravel compiled cache
php artisan clear-compiled

echo "Vendor setup complete."

