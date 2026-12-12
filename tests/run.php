<?php
declare(strict_types=1);
require __DIR__.'/../autoload.php';
use App\Repository\ProductRepository;use App\Service\CartService;
$repo=new ProductRepository(__DIR__.'/../data/products.json');$state=[];$cart=new CartService($repo,$state);
$scenarios=json_decode((string)file_get_contents(__DIR__.'/../data/cart_scenarios.json'),true,flags:JSON_THROW_ON_ERROR);
foreach($scenarios as $index=>$scenario){$state=[];$cart=new CartService($repo,$state);foreach($scenario['steps'] as $step){$parts=explode(':',$step);$action=$parts[0];$id=(int)$parts[1];if($action==='add')$cart->add($id);elseif($action==='remove')$cart->remove($id);elseif($action==='set')$cart->setQuantity($id,(int)$parts[2]);}$expected=[];foreach($scenario['expected'] as $id=>$qty)$expected[(int)$id]=(int)$qty;if($cart->state()!==$expected)throw new RuntimeException('Сценарий корзины '.($index+1).' не пройден.');echo '[OK] cart scenario '.($index+1)."\n";}
$state=[];$cart=new CartService($repo,$state);$cart->add(1);$cart->add(1);if($cart->count()!==2||$cart->total()!==1800.0)throw new RuntimeException('Расчёт количества или суммы неверен.');try{$cart->setQuantity(1,0);throw new RuntimeException('Нулевое количество принято.');}catch(InvalidArgumentException){echo "[OK] Проверка количества\n";}echo "[OK] Итого корзины: ".number_format($cart->total(),2,',',' ' )."\n";
