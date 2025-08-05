include .env
export

up:
	docker compose up -d --build && \
	echo "------------------------------------------" && \
	echo "🛳️ - Starting Docker containers" && \
	echo "------------------------------------------" 

test:
	docker exec -it $$(docker compose ps -q app) php artisan test
	echo "------------------------------------------" && \
	echo "🧪 - Testing running successfully" && \
	echo "------------------------------------------"

xbug:
	docker exec -it $$(docker compose ps -q app) php -d xdebug.mode=coverage ./vendor/bin/phpunit --coverage-text

down:
	docker compose down
	echo "------------------------------------------" && \
	echo "🚦 - Stopping Docker containers"  && \
	echo "------------------------------------------"


php-bash:
	docker exec -it $$(docker compose ps -q app) /bin/bash
	echo "------------------------------------------" && \
	echo "📡 - Opening Bash in the app container"  && \
	echo "------------------------------------------" 


phpstan:
	docker exec -it $$(docker compose ps -q app) ./vendor/bin/phpstan analyse --memory-limit=512M
	echo "------------------------------------------" && \
	echo "🔬 - Phpstan verify successfully" && \
	echo "------------------------------------------" 

migrate:
	docker exec -it $$(docker compose ps -q app) php artisan migrate
	echo "------------------------------------------" && \
	echo "🏗️ - Running migrations" && \
	echo "------------------------------------------" 

migrate-status:
	docker exec -it $$(docker compose ps -q app) php artisan migrate:status
	echo "------------------------------------------" && \
	echo "🔎 - Migration status displayed" && \
	echo "------------------------------------------"

seed:
	docker exec -it $$(docker compose ps -q app) php artisan db:seed


clear-cache:
	docker exec -it $$(docker compose ps -q app) php artisan config:clear
	docker exec -it $$(docker compose ps -q app) php artisan route:clear
	docker exec -it $$(docker compose ps -q app) php artisan view:clear
	docker exec -it $$(docker compose ps -q app) php artisan cache:clear
	docker exec -it $$(docker compose ps -q app) composer dump-autoload
	echo "------------------------------------------" && \
	echo "🧽 - Cache cleared successfully!"  && \
	echo "------------------------------------------" 


init:
	docker compose up -d --build && \
	docker exec -it $$(docker compose ps -q app) chown -R www-data:www-data storage && \
	docker exec -it $$(docker compose ps -q app) php artisan key:generate && \
	docker exec -it $$(docker compose ps -q app) php artisan migrate && \
	docker exec -it $$(docker compose ps -q app) php artisan config:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan route:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan view:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan cache:clear && \
	docker exec -it $$(docker compose ps -q app) php artisan db:seed && \
	echo "------------------------------------------" && \
	echo "🚀 - Container db Running" && \
	echo "🚀 - Container nginx Running" && \
	echo "🚀 - Container phpmyadmin Running" && \
	echo "🚀 - Container app Running"&& \
	echo "🏗️ - Migration running success" && \
	echo "------------------------------------------" && \
	echo "🔩 - API: http://localhost:$(EXPORT_PORT_API)/api"  && \
	echo "🌐 - Front-End: http://localhost:$(EXPORT_PORT_WEB)"  && \
	echo "📊 - PhpMyAdmin: http://localhost:$(EXPORT_PORT_PHPMYADMIN)" && \
	echo "------------------------------------------" 


reset:
	docker compose down --volumes --remove-orphans && \
	docker images -q | xargs -r docker rmi -f && \
	docker volume prune -f && \
	echo "------------------------------------------" && \
	echo "🚨 - Project reset successfully!"  && \
	echo "------------------------------------------" 
