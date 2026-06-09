<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiDocsController
{
    public function openapi(Request $request): JsonResponse
    {
        $serverUrl = rtrim($request->getSchemeAndHttpHost(), '/').'/api';

        $spec = [
            'openapi' => '3.0.3',
            'info' => [
                'title' => 'UniERP API',
                'version' => '1.0.0',
            ],
            'servers' => [
                ['url' => $serverUrl],
            ],
            'security' => [
                ['sanctumAuth' => []],
            ],
            'components' => [
                'securitySchemes' => [
                    'sanctumAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'token',
                    ],
                ],
                'schemas' => [
                    'ApiResponse' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean'],
                            'message' => ['type' => 'string'],
                            'data' => [],
                        ],
                        'required' => ['success'],
                    ],
                ],
            ],
            'paths' => [
                '/notes' => [
                    'get' => [
                        'summary' => 'Lister les notes',
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/notes/{note}' => [
                    'get' => [
                        'summary' => 'Détails d’une note',
                        'parameters' => [
                            [
                                'name' => 'note',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/absences' => [
                    'get' => [
                        'summary' => 'Lister les absences',
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'post' => [
                        'summary' => 'Créer une absence',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'multipart/form-data' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'module_id' => ['type' => 'integer'],
                                            'date' => ['type' => 'string', 'format' => 'date'],
                                            'motif' => ['type' => 'string', 'maxLength' => 500],
                                            'justificatif' => ['type' => 'string', 'format' => 'binary'],
                                        ],
                                        'required' => ['module_id', 'date'],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => ['description' => 'Created'],
                            '422' => ['description' => 'Validation error'],
                        ],
                    ],
                ],
                '/edt' => [
                    'get' => [
                        'summary' => 'Emploi du temps (FullCalendar JSON)',
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/modules' => [
                    'get' => [
                        'summary' => 'Lister les modules accessibles',
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/modules/{module}' => [
                    'get' => [
                        'summary' => 'Détails d’un module',
                        'parameters' => [
                            [
                                'name' => 'module',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                '/reservations' => [
                    'get' => [
                        'summary' => 'Lister les réservations',
                        'responses' => [
                            '200' => [
                                'description' => 'OK',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/ApiResponse'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'post' => [
                        'summary' => 'Créer une réservation (anti-conflit côté serveur)',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'salle_id' => ['type' => 'integer'],
                                            'title' => ['type' => 'string'],
                                            'start_at' => ['type' => 'string', 'format' => 'date-time'],
                                            'end_at' => ['type' => 'string', 'format' => 'date-time'],
                                            'purpose' => ['type' => 'string'],
                                        ],
                                        'required' => ['salle_id', 'title', 'start_at', 'end_at'],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => ['description' => 'Created'],
                            '422' => ['description' => 'Conflict or validation error'],
                        ],
                    ],
                ],
                '/reservations/{reservation}/approve' => [
                    'patch' => [
                        'summary' => 'Approver une réservation (admin)',
                        'responses' => [
                            '200' => ['description' => 'OK'],
                        ],
                    ],
                ],
                '/demandes' => [
                    'get' => [
                        'summary' => 'Lister les demandes',
                        'responses' => [
                            '200' => ['description' => 'OK'],
                        ],
                    ],
                    'post' => [
                        'summary' => 'Créer une demande (avec fichier optionnel)',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'multipart/form-data' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'type' => ['type' => 'string'],
                                            'subject' => ['type' => 'string'],
                                            'description' => ['type' => 'string'],
                                            'file' => ['type' => 'string', 'format' => 'binary'],
                                        ],
                                        'required' => ['type', 'subject', 'description'],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => ['description' => 'Created'],
                            '422' => ['description' => 'Validation error'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json($spec);
    }

    public function postmanCollection(Request $request): JsonResponse
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost(), '/').'/api';

        $collection = [
            'info' => [
                'name' => 'UniERP API',
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'item' => [
                [
                    'name' => 'GET /notes',
                    'request' => [
                        'method' => 'GET',
                        'header' => [
                            ['key' => 'Accept', 'value' => 'application/json'],
                        ],
                        'url' => $baseUrl.'/notes',
                    ],
                ],
                [
                    'name' => 'GET /absences',
                    'request' => [
                        'method' => 'GET',
                        'header' => [
                            ['key' => 'Accept', 'value' => 'application/json'],
                        ],
                        'url' => $baseUrl.'/absences',
                    ],
                ],
                [
                    'name' => 'GET /edt',
                    'request' => [
                        'method' => 'GET',
                        'header' => [
                            ['key' => 'Accept', 'value' => 'application/json'],
                        ],
                        'url' => $baseUrl.'/edt',
                    ],
                ],
                [
                    'name' => 'GET /modules',
                    'request' => [
                        'method' => 'GET',
                        'header' => [
                            ['key' => 'Accept', 'value' => 'application/json'],
                        ],
                        'url' => $baseUrl.'/modules',
                    ],
                ],
            ],
        ];

        return response()->json($collection);
    }
}

