<?php

foreach (glob(dirname(__DIR__) . '/routes/*.php') as $routeFile) {
    require_once $routeFile;
}