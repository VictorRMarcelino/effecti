<?php

function errorHandler(int $errno, string $errstr, string $errfile, int $errline) {
    echo json_encode(['message' => $errstr]);
    http_response_code(500);
}

set_error_handler('errorHandler');

function handleException(Throwable $ex) {
    $code = $ex->getCode();
    echo json_encode(['code' => $code, 'message' => $ex->getMessage()]);
    http_response_code(500);
}

set_exception_handler('handleException');