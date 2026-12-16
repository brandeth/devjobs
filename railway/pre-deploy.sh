#!/bin/sh
# Railway pre-deploy command: sh railway/pre-deploy.sh
# Runs before each deploy goes live, in its own container; if it fails, the
# deploy stops and the current version keeps running. See docs/deploy-railway.md.
set -e

# Update the database.
php artisan migrate --force

# Seed (or refresh) the job board's sample companies and jobs. Safe on every
# deploy: it updates existing rows, so job IDs and shared links stay the same.
php artisan db:seed --class=JobListingSeeder --force
