.PHONY: install test shell

install:
	docker-compose run --rm php composer install

test: install
	docker-compose run --rm php ./vendor/bin/phpunit

shell:
	docker-compose run --rm php bash
