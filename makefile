start:
	echo "Starting Docker containers" && \
	docker compose up -d --build

test:
	docker exec -it $$(docker compose ps -q app) php artisan test

stop:
	echo "Stopping Docker containers" && \
	docker compose down

php-bash:
	echo "Opening Bash in the app container"
	docker exec -it $$(docker compose ps -q app) /bin/bash

phpstan:
	docker exec -it $$(docker compose ps -q app) composer require --dev phpstan/phpstan
	docker exec -it $$(docker compose ps -q app) ./vendor/bin/phpstan analyse --memory-limit=512M


migrate:
	echo "Running migrations" && \
	docker exec -it $$(docker compose ps -q app) php artisan migrate

migrate-status:
	echo "Migration status displayed" && \
	docker exec -it $$(docker compose ps -q app) php artisan migrate:status

clear-cache:
	docker exec -it $$(docker compose ps -q app) php artisan config:clear
	docker exec -it $$(docker compose ps -q app) php artisan route:clear
	docker exec -it $$(docker compose ps -q app) php artisan view:clear
	docker exec -it $$(docker compose ps -q app) php artisan cache:clear
	docker exec -it $$(docker compose ps -q app) composer dump-autoload
	echo "Cache cleared successfully!"

init:
	docker compose up -d --build && \
	docker exec -it $$(docker compose ps -q app) chown -R www-data:www-data storage && \
	docker exec -it $$(docker compose ps -q app) php artisan key:generate && \
	docker exec -it $$(docker compose ps -q app) php artisan config:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan route:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan view:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan cache:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan migrate && \
	echo "Server initialized successfully!" && \
	echo "Base URL: http://localhost:8080/api"

reset:
	docker compose down --volumes --remove-orphans && \
	docker images -q | xargs -r docker rmi -f && \
	docker volume prune -f && \
	echo "Project reset successfully!"
