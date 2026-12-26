set -e
mkdir -p app/Http/Controllers/Api app/Http/Resources

grep -q "routes/api.php" bootstrap/app.php || sed -i "/web: __DIR__/a\        api: __DIR__.'/../routes/api.php'," bootstrap/app.php
grep -q "shouldRenderJsonWhen" bootstrap/app.php || sed -i '/->withExceptions(/a\        $exceptions->shouldRenderJsonWhen(fn ($request) => $request->is("api/*"));' bootstrap/app.php
grep -q "'jwt'" config/auth.php || sed -i "/'guards' => \[/a\        'api' => ['driver' => 'jwt', 'provider' => 'users']," config/auth.php
grep -q "'jwt'" config/auth.php

cat > app/Http/Resources/UserResource.php <<'EOF'
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'email' => $this->email];
    }
}
EOF

cat > app/Http/Controllers/Api/AuthController.php <<'EOF'
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $token = auth('api')->login(User::create($data));

        return $this->token($token, 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return $this->token($token);
    }

    public function me()
    {
        return new UserResource(auth('api')->user());
    }

    public function refresh()
    {
        return $this->token(auth('api')->refresh());
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Logged out']);
    }

    private function token(string $token, int $status = 200)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], $status);
    }
}
EOF

cat > routes/api.php <<'EOF'
<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});
EOF

rm d.sh
git add .
git commit -m "Add JWT authentication API"
git push
curl -s -X POST http://127.0.0.1:8000/api/v1/auth/login -H "Accept: application/json" -d email=demo@example.com -d password=password || echo "Server is not running"