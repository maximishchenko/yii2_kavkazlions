PHP  ?= php
GULP ?= npx gulp
FILE ?= .

.DEFAULT_GOAL := help

.PHONY: tests typing build sprite compress convert-images convert-video geocode-events

help:
	@echo Targets:
	@echo   make sprite    		- build frontend/web/images/sprites/sprite.svg from frontend/web/images/sprites/svg
	@echo   make compress  		- minify JS/CSS and regenerate frontend/config/assets-prod.php
	@echo   make build     		- sprite + compress
	@echo   make typing			- run static type analize. Run make typing
	@echo   make convert-images		- convert jpg/png to webp via php yii images/convert-to-webp
	@echo   make convert-video		- convert pending video to webm via php yii video/convert
	@echo   make geocode-events		- fill missing event coordinates via php yii events/geocode

build: sprite compress

tests:
	php vendor/bin/codecept run --env php-builtin

typing:
	php vendor/bin/phpstan analyse

compress:
	$(GULP) copy-assets --gulpfile gulpfileTask.js
	$(PHP) yii asset assets.php frontend/config/assets-prod.php

sprite:
	$(GULP) svg-sprite --gulpfile gulpfileTask.js

convert-images:
	$(PHP) yii images/convert-to-webp

convert-video:
	$(PHP) yii video/convert

geocode-events:
	$(PHP) yii events/geocode
