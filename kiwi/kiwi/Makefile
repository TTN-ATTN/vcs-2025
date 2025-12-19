WORDPRESS_TOOLBOX=docker-compose run --rm wp_service_1_toolbox

start:  
	#@mkdir wordpress db_data
	docker-compose up -d --build --force-recreate

stop:  
	docker-compose stop

wordpress_install: start  
	$(WORDPRESS_TOOLBOX) install

wordpress_configure:
	$(WORDPRESS_TOOLBOX) configure

wordpress_reinstall:
	docker-compose stop
	docker-compose rm -f
	@sudo rm -rf wordpress db_data
	@mkdir wordpress db_data
	docker-compose up -d --build --force-recreate
	$(WORDPRESS_TOOLBOX) configure

clean: stop  
	@echo "💥 Removing Wordpress..."
	@sudo rm -rf wordpress db_data
	docker image prune -f
	docker volume prune -f
	@echo "💥 Removing Docker containers..."
	docker-compose rm -f