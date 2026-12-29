.DEFAULT_GOAL := help

PHP_VERSION ?= 8.2
PHP_IMAGE ?= php:$(PHP_VERSION)-cli
DOCKER_TTY ?= $(shell test -t 0 && echo -it)
DOCKER_RUN = docker run $(DOCKER_TTY) --rm -v "$(CURDIR):/opt/project" -w /opt/project $(PHP_IMAGE)

.PHONY: help
help: ## Displays this list of targets with descriptions
	@grep -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[32m%-30s\033[0m %s\n", $$1, $$2}'

.PHONY: code-style
code-style:
	$(DOCKER_RUN) vendor/bin/phpcs

.PHONY: fix-code-style
fix-code-style:
	$(DOCKER_RUN) vendor/bin/phpcbf

.PHONY: static-code-analysis
static-code-analysis: #vendor ## Runs a static code analysis with phpstan/phpstan and vimeo/psalm
	$(DOCKER_RUN) vendor/bin/phpstan --memory-limit=1G --configuration=phpstan.neon
	$(DOCKER_RUN) vendor/bin/psalm.phar --show-info=true --threads=4

.PHONY: test
test: test-unit test-functional ## Runs all test suites with phpunit/phpunit
	$(DOCKER_RUN) vendor/bin/phpunit

.PHONY: test-unit
test-unit: ## Runs unit tests with phpunit/phpunit
	$(DOCKER_RUN) vendor/bin/phpunit --testsuite=unit

.PHONY: test-functional
test-functional: ## Runs unit tests with phpunit/phpunit
	$(DOCKER_RUN) vendor/bin/phpunit --testsuite=integration

.PHONY: dependency-analysis
dependency-analysis: vendor ## Runs a dependency analysis with maglnet/composer-require-checker
	$(DOCKER_RUN) .phive/composer-require-checker check --config-file=/opt/project/composer-require-checker.json

vendor: composer.json composer.lock
	composer validate --no-check-publish
	composer install --no-interaction --no-progress

.PHONY: benchmark
benchmark:
	$(DOCKER_RUN) tools/phpbench run

.PHONY: rector
rector: ## Refactor code using rector
	$(DOCKER_RUN) vendor/bin/rector process

.PHONY: pre-commit-test
pre-commit-test: fix-code-style test code-style static-code-analysis

.PHONY: docs
docs: ## Generate documentation
	docker run -it --rm -v${PWD}:/opt/project -w /opt/project phpdoc/phpdoc:3-unstable
