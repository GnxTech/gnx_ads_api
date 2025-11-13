<?php

class Response
{
    public static function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public static function success($data = null, $message = 'Sucesso', $statusCode = 200)
    {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    public static function error($message = 'Erro', $statusCode = 400, $errors = null)
    {
        self::json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    public static function unauthorized($message = 'Não autorizado')
    {
        self::error($message, 401);
    }

    public static function forbidden($message = 'Acesso negado')
    {
        self::error($message, 403);
    }

    public static function notFound($message = 'Recurso não encontrado')
    {
        self::error($message, 404);
    }

    public static function serverError($message = 'Erro interno do servidor')
    {
        self::error($message, 500);
    }
}