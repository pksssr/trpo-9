<?php
declare(strict_types=1);
session_start();
require __DIR__.'/../autoload.php'; require __DIR__.'/../src/helpers.php';
use App\Repository\ProductRepository; use App\Service\CartService; use App\Controller\CatalogController; use App\Controller\CartController; use App\Core\Router;
$repo=new ProductRepository(__DIR__.'/../data/products.json'); $_SESSION['cart']??=[]; $cart=new CartService($repo,$_SESSION['cart']);
$catalog=new CatalogController($repo,$cart); $cartController=new CartController($cart); $router=new Router();
$router->add('GET','/',static fn()=>\render('home',['count'=>$cart->count()])); $router->add('GET','/catalog',[$catalog,'index']); $router->add('GET','/cart',[$cartController,'index']);
$router->add('POST','/cart/add',[$cartController,'add']); $router->add('POST','/cart/update',[$cartController,'update']); $router->add('POST','/cart/remove',[$cartController,'remove']);
$path=rtrim((string)parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH),'/')?:'/';
try{$router->dispatch($_SERVER['REQUEST_METHOD']??'GET',$path);}catch(\InvalidArgumentException $e){http_response_code(422);$_SESSION['flash']=$e->getMessage();\redirect('/cart');}catch(Throwable $e){http_response_code(500);error_log($e->getMessage());echo 'Внутренняя ошибка приложения.';}
