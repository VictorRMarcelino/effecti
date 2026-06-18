<?php

use src\core\Requisicao;
use src\model\Log;

function errorHandler(int $errno, string $errstr) {
    $code = $errno;

    if (($code < 100 || $code > 600) || is_string($code)) {
        $code = 500;
    }

    Requisicao::getInstance()->setCode($code);
    Requisicao::getInstance()->setRetorno(['message' => $errstr]);
    Requisicao::getInstance()->response();
    Log::create(['code' => $code, 'mensagem' => $errstr]);
}

function handleException(Throwable $ex) {
    $code = $ex->getCode();
    $message = $ex->getMessage();

    if (($code < 100 || $code > 600) || is_string($code)) {
        $code = 500;
    }

    Requisicao::getInstance()->setCode($code);
    Requisicao::getInstance()->setRetorno(['message' => $message]);
    Requisicao::getInstance()->response();
    Log::create(['code' => $code, 'mensagem' => $message]);
}

set_error_handler('errorHandler');
set_exception_handler('handleException');