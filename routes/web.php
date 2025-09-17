<?php

use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\CheckInstall;
use App\Http\Middleware\CheckLogin;
use App\Http\Middleware\RateLimiting;
use App\Http\Middleware\SystemLog;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// 系统首页
/*
Route::get('/', function() {
    return redirect('/' . config('easyadmin.ADMIN'));
})->middleware([CheckInstall::class]);
*/
// PC 前台首页（替换原来的后台重定向）
Route::get('/', [\App\Http\Controllers\front\HomeController::class, 'index'])
    ->middleware([CheckInstall::class]);

// 首次安装管理系统
Route::controller(\App\Http\Controllers\common\InstallController::class)->group(function() {
    Route::match(['get', 'post'], '/install', 'index');
});

// ========================== 前台 PC 站路由 ==========================
Route::namespace('\App\Http\Controllers\front')
    ->middleware([CheckInstall::class])   // 只保留必要中间件；不要用后台的登录/鉴权中间件
    ->group(function () {

        // 首页（上面已用 FQCN 写过一次，这里给相对写法示例，二选一即可）
        // Route::get('/', 'HomeController@index');

        // 授权合作
        Route::get('/cooperation', 'CooperationController@index');
        Route::get('/license', 'LicenseController@index');
        Route::get('/news', 'NewsController@index');
        Route::get('/notice', 'NoticeController@index');
        Route::get('/report', 'ReportController@index');
        Route::get('/contact', 'ContactController@index');
        Route::post('/report/upload', 'ReportController@upload');
        Route::post('/report/addreport', 'ReportController@addreport');
        Route::post('/contact/addcontact', 'ContactController@addcontact');
        Route::get('/news/detail/{id}', 'NewsController@detail');
        Route::post('/licence/query', 'LicenseController@query');


        // 新闻
        /*
        Route::prefix('news')->group(function () {
            Route::get('/', 'NewsController@index');                        // 列表：?q=&category_id=
            Route::get('/{id}-{slug?}', 'NewsController@show')->whereNumber('id'); // 详情：带 slug 更利于 SEO
        });
        */

        // 分类聚合
        #Route::get('/category/{id}', 'CategoryController@show')->whereNumber('id');

        // 留言（GET 表单 + POST 提交）
        #Route::get('/message', 'MessageController@create');
        #Route::post('/message', 'MessageController@store');

        // 举报（GET 表单 + POST 提交）
        #Route::get('/report', 'ReportController@create');
        #Route::post('/report', 'ReportController@store');

        // 站点地图 / RSS（可选）
        // Route::get('/sitemap.xml', 'SitemapController@index');
        // Route::get('/rss.xml', 'SitemapController@rss');
    });
// ======================== 前台 PC 站路由 End ========================


// 后台所有路由
$admin = config('admin.admin_alias_name');

Route::middleware([CheckInstall::class, RateLimiting::class, CheckLogin::class, SystemLog::class, CheckAuth::class])->group(function() use ($admin) {
    Route::prefix($admin)->group(function() {

        // 后台首页
        Route::get('/', [\App\Http\Controllers\admin\IndexController::class, 'index']);

        $adminNamespace = config('admin.controller_namespace');
        // 动态路由 (匹配 secondary/controller.action)
        Route::match(['get', 'post'], '/{secondary}.{controller}/{action}', function($secondary, $controller, $action) use ($adminNamespace) {

            $namespace = $adminNamespace . $secondary . '\\';
            $className = $namespace . ucfirst($controller . "Controller");
            $className = Str::studly($className);
            return webRouteExtracted($className, $action);
        });

        // 动态路由 (匹配 controller)
        Route::match(['get', 'post'], '/{controller}/', function($controller) use ($adminNamespace) {
            $namespace = $adminNamespace;
            $className = $namespace . ucfirst($controller . "Controller");
            $action    = 'index';
            return webRouteExtracted($className, $action);
        });

        // 动态路由 (匹配 controller/action)
        Route::match(['get', 'post'], '/{controller}/{action}', function($controller, $action) use ($adminNamespace) {
            $namespace = $adminNamespace;
            $className = $namespace . ucfirst($controller . "Controller");
            return webRouteExtracted($className, $action);
        });

    });
});


if (!function_exists('webRouteExtracted')) {

    function webRouteExtracted(string $className, string $action)
    {
        if (class_exists($className)) {
            $obj = new $className();
            if (method_exists($obj, $action)) {
                $reflectionClass = new ReflectionClass($className);
                $actionMethod    = $reflectionClass->getMethod($action);
                $args            = [];
                foreach ($actionMethod->getParameters() as $items) {
                    try {
                        if ($items->hasType()) {
                            $type   = $items->getType()->getName();
                            $args[] = str_contains($type, 'App\\') ? new $type() : Container::getInstance()->make($type);
                        } else {
                            $args[] = request($items->getName(), '');
                        }
                    } catch (Throwable $exception) {
                    }
                }
                return call_user_func([$obj, $action], ...$args);
            }
        }
        abort(404);
    }
}
