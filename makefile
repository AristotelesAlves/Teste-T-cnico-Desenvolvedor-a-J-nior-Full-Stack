include .env
export

up:
	docker compose up -d --build && \
	echo "------------------------------------------" && \
	echo "🛳️ - Starting Docker containers" && \
	echo "------------------------------------------" 

test:
	docker compose exec -T app php artisan test
	echo "------------------------------------------" && \
	echo "🧪 - Testing running successfully" && \
	echo "------------------------------------------"

xbug:
	docker compose exec -T app php -d xdebug.mode=coverage ./vendor/bin/phpunit --coverage-Text

down:
	docker compose down
	echo "------------------------------------------" && \
	echo "🚦 - Stopping Docker containers"  && \
	echo "------------------------------------------"


php-bash:
	docker compose exec -T app /bin/bash
	echo "------------------------------------------" && \
	echo "📡 - Opening Bash in the app container"  && \
	echo "------------------------------------------" 


phpstan:
	docker compose exec -T app ./vendor/bin/phpstan analyse --memory-limit=512M
	echo "------------------------------------------" && \
	echo "🔬 - Phpstan verify successfully" && \
	echo "------------------------------------------" 

migrate:
	docker compose exec -T app php artisan migrate
	echo "------------------------------------------" && \
	echo "🏗️ - Running migrations" && \
	echo "------------------------------------------" 

migrate-status:
	docker compose exec -T app php artisan migrate:status
	echo "------------------------------------------" && \
	echo "🔎 - Migration status displayed" && \
	echo "------------------------------------------"

clear-cache:
	docker compose exec -T app php artisan config:clear
	docker compose exec -T app php artisan route:clear
	docker compose exec -T app php artisan view:clear
	docker compose exec -T app php artisan cache:clear
	docker compose exec -T app composer dump-autoload
	echo "------------------------------------------" && \
	echo "🧽 - Cache cleared successfully!"  && \
	echo "------------------------------------------" 


init:
	docker compose up -d --build && \
	docker compose exec -T app chown -R www-data:www-data storage && \
	docker compose exec -T app php artisan key:generate && \
	docker compose exec -T app php artisan migrate && \
	docker compose exec -T app php artisan config:clear && \
	docker compose exec -T app php artisan route:clear && \
	docker compose exec -T app php artisan view:clear && \
	docker compose exec -T app php artisan cache:clear && \
	echo "------------------------------------------" && \
	echo "🚀 - Container db Running" && \
	echo "🚀 - Container nginx Running" && \
	echo "🚀 - Container phpmyadmin Running" && \
	echo "🚀 - Container app Running"&& \
	echo "🏗️ - Migration running success" && \
	echo "------------------------------------------" && \
	echo "🔩 - API: http://localhost:$(EXPORT_PORT_API)/api"  && \
	echo "🌐 - Front-End: https://localhost:$(EXPORT_PORT_WEB)"  && \
	echo "📊 - PhpMyAdmin: http://localhost:$(EXPORT_PORT_PHPMYADMIN)" && \
	echo "------------------------------------------" 


reset:
	docker compose down --volumes --remove-orphans && \
	docker images -q | xargs -r docker rmi -f && \
	docker volume prune -f && \
	echo "------------------------------------------" && \
	echo "🚨 - Project reset successfully!"  && \
	echo "------------------------------------------" 
