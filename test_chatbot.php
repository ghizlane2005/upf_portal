<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = App\Models\User::where('email', 'etudiant@univ.ma')->first();
Illuminate\Support\Facades\Auth::login($user);

$request = Illuminate\Http\Request::create('/etudiant/chatbot/message', 'POST', ['message' => 'mes notes']);
// CSRF isn't normally enforced if we call it this way, but maybe it is. 
// We can just call the controller directly.

$controller = new App\Http\Controllers\Etudiant\ChatbotController();
$response = $controller->sendMessage($request);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content: " . $response->getContent() . "\n";
